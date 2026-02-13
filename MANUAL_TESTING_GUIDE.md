# Manual Testing Guide for REACH

## Quick Start Testing Session

### Prerequisites
1. Open your browser (Chrome recommended)
2. Navigate to: http://resume-builder.test
3. Have this checklist open side-by-side
4. Mark items as you test them

---

## Session 1: Authentication & Dashboard (15 minutes)

### Test 1.1: Registration
**URL:** http://resume-builder.test/register

**Steps:**
1. Click "Register" or navigate to /register
2. Leave all fields empty → Click "Register"
   - ✅ Expected: Validation errors shown
3. Fill form with:
   - Name: `Test User`
   - Email: `test@example.com`
   - Password: `Test123!@#`
   - Confirm: `Test123!@#`
4. Click "Register"
   - ✅ Expected: Success message or redirect to dashboard
   - ✅ Expected: Email verification notice (if enabled)

**Issues Found:**
```
[Write any issues here]
```

---

### Test 1.2: Login
**URL:** http://resume-builder.test/login

**Steps:**
1. Navigate to /login
2. Try wrong password:
   - Email: `test@example.com`
   - Password: `WrongPassword`
   - ✅ Expected: Error message "Invalid credentials"
3. Try correct credentials:
   - Email: `test@example.com`
   - Password: `Test123!@#`
   - ✅ Expected: Redirect to /dashboard

**Issues Found:**
```
[Write any issues here]
```

---

### Test 1.3: Dashboard
**URL:** http://resume-builder.test/dashboard

**Checklist:**
- [ ] User name displayed correctly
- [ ] Stats cards showing (Resumes, Cover Letters, Posts)
- [ ] Navigation menu visible
- [ ] Credit badge visible (should show "3 credits")
- [ ] Dark mode toggle works
- [ ] No console errors (F12 → Console tab)

**Issues Found:**
```
[Write any issues here]
```

---

## Session 2: Resume Builder (30 minutes)

### Test 2.1: Create Resume - Basic Info
**URL:** http://resume-builder.test/resumes/create

**Steps:**
1. Navigate to /resumes/create
2. Fill basic information:
   ```
   Full Name: John Doe
   Job Title: Senior Software Engineer
   Email: john.doe@example.com
   Phone: +1 234 567 8900
   Location: San Francisco, CA
   LinkedIn: https://linkedin.com/in/johndoe
   GitHub: https://github.com/johndoe
   Portfolio: https://johndoe.com
   ```
3. Don't save yet - continue to next test

**Issues Found:**
```
[Write any issues here]
```

---

### Test 2.2: AI Professional Summary
**Still on:** /resumes/create

**Steps:**
1. Scroll to "Professional Summary" section
2. Check credit badge (should show "3 credits")
3. Click "Generate with AI"
4. Wait for generation (should take 4-10 seconds)
5. ✅ Expected: Summary generated
6. ✅ Expected: Credit badge now shows "2 credits"
7. Edit the generated summary if needed

**Issues Found:**
```
[Write any issues here]
```

---

### Test 2.3: Work Experience
**Still on:** /resumes/create

**Steps:**
1. Click "Add Work Experience"
2. Fill first job:
   ```
   Company: Tech Corp
   Position: Senior Developer
   Start Date: 2020-01
   End Date: Leave empty
   ☑ Current Position: Check this
   Description: Leading development team...
   ```
3. Click "Add Work Experience" again
4. Fill second job:
   ```
   Company: StartupXYZ
   Position: Full Stack Developer
   Start Date: 2018-06
   End Date: 2019-12
   ☐ Current Position: Unchecked
   Description: Built web applications...
   ```
5. Try editing first work experience
6. Try deleting second work experience

**Issues Found:**
```
[Write any issues here]
```

---

### Test 2.4: Education
**Still on:** /resumes/create

**Steps:**
1. Click "Add Education"
2. Fill:
   ```
   Institution: University of Technology
   Degree: Bachelor of Science
   Field: Computer Science
   Start Date: 2014-09
   End Date: 2018-05
   GPA: 3.8
   ```
3. Test GPA validation:
   - Try entering 5.0 (should error)
   - Try entering -1.0 (should error)
   - Enter valid 3.8

**Issues Found:**
```
[Write any issues here]
```

---

### Test 2.5: Skills
**Still on:** /resumes/create

**Steps:**
1. Click "Add Skill"
2. Add multiple skills:
   ```
   - Laravel (Expert)
   - PHP (Advanced)
   - JavaScript (Advanced)
   - MySQL (Intermediate)
   - Git (Advanced)
   ```
3. Verify proficiency bars display correctly
4. Try editing a skill
5. Try deleting a skill

**Issues Found:**
```
[Write any issues here]
```

---

### Test 2.6: Save Resume
**Still on:** /resumes/create

**Steps:**
1. Click "Save as Draft"
2. ✅ Expected: Success message
3. ✅ Expected: Redirect to /resumes
4. Verify resume appears in list

**Issues Found:**
```
[Write any issues here]
```

---

### Test 2.7: PDF Export
**URL:** http://resume-builder.test/resumes

**Steps:**
1. Find the resume you just created
2. Click "Download PDF" or similar button
3. ✅ Expected: PDF downloads
4. Open PDF and check:
   - [ ] All sections present
   - [ ] Formatting looks professional
   - [ ] No missing data
   - [ ] Text is readable

**Issues Found:**
```
[Write any issues here]
```

---

## Session 3: Cover Letter Builder (20 minutes)

### Test 3.1: Create Cover Letter
**URL:** http://resume-builder.test/cover-letters/create

**Steps:**
1. Navigate to /cover-letters/create
2. Fill basic info:
   ```
   Title: Application for Senior Developer
   Company: Google
   Position: Senior Software Engineer
   Hiring Manager: Jane Smith
   ```
3. Select the resume you created earlier (if dropdown available)
4. Check credit badge (should show "2 credits" from earlier)

**Issues Found:**
```
[Write any issues here]
```

---

### Test 3.2: AI Cover Letter Generation
**Still on:** /cover-letters/create

**Steps:**
1. Click "Generate with AI"
2. Wait for generation
3. ✅ Expected: Cover letter generated
4. ✅ Expected: Credit badge shows "1 credit"
5. Check if resume data was used (mentions your skills/experience)
6. Edit the generated content
7. Click "Save"

**Issues Found:**
```
[Write any issues here]
```

---

## Session 4: LinkedIn Post Generator (15 minutes)

### Test 4.1: Generate LinkedIn Post
**URL:** http://resume-builder.test/linkedin-posts/create

**Steps:**
1. Navigate to /linkedin-posts/create
2. Enter topic:
   ```
   I just completed a challenging project using Laravel and AI integration
   ```
3. Select Tone: "Professional"
4. Select Audience: "Developers & Tech"
5. Check credit badge (should show "1 credit")
6. Click "Generate Post"
7. Wait for generation
8. ✅ Expected: Post generated with:
   - Proper formatting
   - Line breaks
   - 3-5 hashtags
   - 150-300 words
9. ✅ Expected: Credit badge shows "0 credits"

**Issues Found:**
```
[Write any issues here]
```

---

### Test 4.2: Copy & Save Post
**Still on:** /linkedin-posts/create

**Steps:**
1. Click "Copy to Clipboard"
2. ✅ Expected: "Copied!" message
3. Paste in notepad to verify
4. Enter title: "My Latest Project"
5. Click "Save"
6. ✅ Expected: Redirect to /linkedin-posts
7. Verify post in list

**Issues Found:**
```
[Write any issues here]
```

---

## Session 5: Credits System (10 minutes)

### Test 5.1: Zero Credits Error
**URL:** http://resume-builder.test/resumes/create

**Steps:**
1. Navigate to any AI feature
2. Try to generate (you should have 0 credits now)
3. ✅ Expected: Error message displayed
4. ✅ Expected: Message mentions credit reset or premium
5. ✅ Expected: No credit deduction
6. ✅ Expected: No API call made

**Issues Found:**
```
[Write any issues here]
```

---

### Test 5.2: Premium User Test (Database Required)
**Requires database access**

**Steps:**
1. Open database tool (TablePlus, phpMyAdmin, etc.)
2. Find your user in `users` table
3. Set `is_premium = 1`
4. Refresh any page
5. ✅ Expected: Credit badge shows "∞"
6. Try AI generation multiple times
7. ✅ Expected: All work without errors
8. ✅ Expected: Credits never deducted

**Issues Found:**
```
[Write any issues here]
```

---

## Session 6: Mobile Responsive (10 minutes)

### Test 6.1: Mobile View
**Use Chrome DevTools**

**Steps:**
1. Press F12 → Click device toolbar icon
2. Select "iPhone 12 Pro"
3. Test all pages:
   - [ ] Dashboard
   - [ ] Resume builder
   - [ ] Cover letter builder
   - [ ] LinkedIn post generator
   - [ ] All list pages
4. Check:
   - [ ] Navigation menu works
   - [ ] Forms are usable
   - [ ] Buttons are tappable
   - [ ] No horizontal scroll
   - [ ] Text is readable

**Issues Found:**
```
[Write any issues here]
```

---

## Session 7: Dark Mode (5 minutes)

### Test 7.1: Dark Mode Toggle
**Any page**

**Steps:**
1. Find dark mode toggle (usually in header)
2. Click to enable dark mode
3. ✅ Expected: All colors invert
4. Navigate to different pages
5. ✅ Expected: Dark mode persists
6. Refresh page
7. ✅ Expected: Dark mode still active
8. Toggle back to light mode

**Issues Found:**
```
[Write any issues here]
```

---

## Session 8: Error Handling (10 minutes)

### Test 8.1: 404 Page
**URL:** http://resume-builder.test/nonexistent-page

**Steps:**
1. Navigate to /nonexistent-page
2. ✅ Expected: 404 page displayed
3. ✅ Expected: User-friendly message
4. ✅ Expected: Link to go back home

**Issues Found:**
```
[Write any issues here]
```

---

### Test 8.2: Validation Errors
**Any form**

**Steps:**
1. Try submitting empty forms
2. ✅ Expected: Inline error messages
3. ✅ Expected: Fields highlighted in red
4. ✅ Expected: Helpful error text
5. Fix one error, submit again
6. ✅ Expected: Only remaining errors shown

**Issues Found:**
```
[Write any issues here]
```

---

## Session 9: Performance Check (5 minutes)

### Test 9.1: Page Load Speed
**Use Chrome DevTools**

**Steps:**
1. Press F12 → Network tab
2. Hard refresh (Ctrl+Shift+R)
3. Check "Load" time at bottom
4. ✅ Expected: < 2 seconds
5. Test multiple pages

**Results:**
```
Dashboard: ___ seconds
Resume Builder: ___ seconds
Cover Letter: ___ seconds
LinkedIn Posts: ___ seconds
```

---

### Test 9.2: Console Errors
**Use Chrome DevTools**

**Steps:**
1. Press F12 → Console tab
2. Navigate through all pages
3. ✅ Expected: No red errors
4. Yellow warnings are okay

**Errors Found:**
```
[List any errors here]
```

---

## Final Checklist

### Critical Functionality
- [ ] User can register
- [ ] User can login
- [ ] User can create resume
- [ ] User can generate AI summary
- [ ] User can download PDF
- [ ] User can create cover letter
- [ ] User can generate AI cover letter
- [ ] User can create LinkedIn post
- [ ] Credits system works
- [ ] Credits deduct correctly
- [ ] Zero credits shows error

### UI/UX
- [ ] All pages load without errors
- [ ] Navigation works
- [ ] Forms are usable
- [ ] Buttons work
- [ ] Dark mode works
- [ ] Mobile responsive
- [ ] No visual glitches

### Performance
- [ ] Pages load < 2 seconds
- [ ] AI generates < 10 seconds
- [ ] No console errors
- [ ] Smooth interactions

---

## Summary

**Total Tests Completed:** ___/50

**Critical Issues:** ___
**High Priority Issues:** ___
**Medium Priority Issues:** ___
**Low Priority Issues:** ___

**Overall Status:** 
- [ ] Ready for production
- [ ] Needs minor fixes
- [ ] Needs major fixes
- [ ] Not ready

**Notes:**
```
[Add any additional notes here]
```

**Tested By:** _______________
**Date:** _______________
**Time Spent:** ___ minutes
