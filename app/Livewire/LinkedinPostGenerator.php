<?php

namespace App\Livewire;

use App\Models\LinkedinPost;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('LinkedIn Post Generator')]
class LinkedinPostGenerator extends Component
{
    public $topic = '';

    public $tone = '';

    public $audience = '';

    public $generated_content = '';

    public $title = '';

    public $showResult = false;

    public $isGenerating = false;

    public $toneOptions = [
        '' => 'Auto (AI decides)',
        'professional' => 'Professional',
        'casual' => 'Casual & Friendly',
        'inspirational' => 'Inspirational',
        'educational' => 'Educational',
        'humorous' => 'Humorous',
        'thought-provoking' => 'Thought-Provoking',
    ];

    public $audienceOptions = [
        '' => 'General Audience',
        'recruiters' => 'Recruiters & HR',
        'entrepreneurs' => 'Entrepreneurs',
        'developers' => 'Developers & Tech',
        'marketers' => 'Marketers',
        'executives' => 'Executives & Leaders',
        'students' => 'Students & Graduates',
    ];

    protected $rules = [
        'topic' => 'required|string|min:10|max:500',
        'tone' => 'nullable|string',
        'audience' => 'nullable|string',
        'title' => 'nullable|string|max:255',
    ];

    protected $messages = [
        'topic.required' => 'Please describe what you want to post about.',
        'topic.min' => 'Topic description should be at least 10 characters.',
        'topic.max' => 'Topic description is too long (max 500 characters).',
    ];

    public function generate()
    {
        $this->validate();

        // Check if user has credits
        if (! auth()->user()->hasCredits()) {
            $this->addError('topic', 'You have no AI credits remaining. Credits reset weekly or upgrade to premium for unlimited access.');

            return;
        }

        $this->isGenerating = true;

        try {
            $prompt = $this->buildPrompt();

            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key='.config('services.gemini.api_key'), [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
            ]);

            if ($response->successful()) {
                $this->generated_content = $response->json('candidates.0.content.parts.0.text');
                $this->showResult = true;

                // Deduct credit after successful generation
                auth()->user()->deductCredit();
            } else {
                $this->addError('topic', 'LinkedIn Post Generation failed. Try again later!');
            }
        } catch (\Exception $e) {
            $this->addError('topic', 'Request failed. Please try again.');
        }

        $this->isGenerating = false;
    }

    protected function buildPrompt()
    {
        $prompt = "Role: You are a world-class LinkedIn copywriter and storytelling strategist. Your job is to turn the user's topic into a scroll-stopping LinkedIn post that feels human, insightful, and worth reading to the end.\n\n";
        $prompt .= 'User Input Topic: '.$this->topic."\n";

        if ($this->tone) {
            $prompt .= 'Voice Profile: '.$this->toneOptions[$this->tone].". (Avoid corporate cliches and 'LinkedIn-fluencer' fluff).\n";
        }

        if ($this->audience) {
            $prompt .= 'Target Reader: '.$this->audienceOptions[$this->audience]."\n";
        }

        $prompt .= "\n--- POST STRUCTURE ---\n";
        $prompt .= "1. THE HOOK: Create a 1-2 sentence pattern interrupt. Must be under 200 characters total. Use a bold claim, a relatable conflict, or a counter-intuitive truth.\n";
        $prompt .= "2. THE BODY: Use short paragraphs (1-3 sentences max). Each sentence should provide a new angle. Use double-line spacing between every paragraph for mobile readability.\n";
        $prompt .= "3. THE VALUE: Provide an 'Aha!' moment. Share a framework, a hard-learned lesson, or a step-by-step insight. Do NOT label this as 'The Lesson.'\n";
        $prompt .= "4. THE CTA: A low-friction, natural, open-ended question that invites opinions or experiences.\n";

        $prompt .= "\n--- STYLE CONSTRAINTS ---\n";
        $prompt .= "- Length: Aim for 800–1500 characters unless the topic requires more depth.\n";
        $prompt .= "- Formatting: Use bullet points (•) for lists. No '*' or markdown bolding as LinkedIn doesn't support them.\n";
        $prompt .= "- Language: Conversational, direct, and concrete. No corporate buzzwords.\n";
        $prompt .= "- Forbidden phrases: 'delighted', 'honored', 'thrilled', 'excited to announce', 'game-changer', 'synergy', 'let that sink in', 'stop scrolling'.\n";
        $prompt .= "- Emojis: Use 2-3 maximum, only for emphasis. Avoid emoji-spam.\n";
        $prompt .= "- Do not mention being an AI or explain what you are doing.\n";
        $prompt .= "- Final Output: Return ONLY the post text. No intro, no 'Sure, here is your post', no meta-commentary.\n";

        return $prompt;
    }

    public function save()
    {
        $this->validate([
            'title' => 'nullable|string|max:255',
        ]);

        LinkedinPost::create([
            'user_id' => auth()->id(),
            'title' => $this->title ?: substr($this->topic, 0, 50).'...',
            'topic' => $this->topic,
            'tone' => $this->tone,
            'audience' => $this->audience,
            'generated_content' => $this->generated_content,
        ]);

        session()->flash('message', 'LinkedIn post saved successfully!');

        return redirect()->route('linkedin-posts.index');
    }

    public function resetForm()
    {
        $this->topic = '';
        $this->tone = '';
        $this->audience = '';
        $this->generated_content = '';
        $this->title = '';
        $this->showResult = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.linkedin-post-generator');
    }
}
