# Pilot Academy — Admin Guide

*How to build a course, run the final test, and give out certificates — step by step, in plain English.*

**For:** course managers · **You need:** an admin login · **Where:** your site address + `/admin`

---

## 1. Log in and find your way

Open your site address in a browser and add `/admin` at the end. Sign in with your admin email and password.

You land on the **Dashboard**. Admins see student activity, lesson progress and
certificates. Creators see the Courses, Case Studies, Tutorials and Webinars in
their assigned products, split into published, draft and archived content, with
links to each list. Creators never see learner or partner reporting. The menu on
the left takes you to every part of the academy.

**Change your own name, email, photo or password** from the account menu (click your initials in the top right → **Profile**), or from **Settings** in the sidebar, whose **Profile** tab is the same form. A photo replaces your initials everywhere they show. You are asked for your current password before changing your email or password. This works for creators too, who cannot open **Users**.

**See the academy as a student does:** account menu → **Student site**.

**Change the language** with the language button at the far right of the top bar — it shows the current code, such as **EN**. Pick a language from its menu; the whole panel reloads in it — menus, forms, buttons, messages and the dashboard — and your choice is saved to your account, so the student site follows it too. Alerts in the notification bell are written in your language as well. Emails and certificates go to each student in the language they chose, whoever sends them — so a certificate you regenerate for a French student is still printed in French.

**Correct a translation** under **Settings → Translations** (click **Settings** in the sidebar, then the **Translations** tab across the top). Each line of text is one row, with a column per language, so you can read a line across all five at once. Search for the words you saw on the student site or in the panel, in any language, then click the cell in the language you want to fix, type the new wording in **Correction** and save — everyone sees it straight away. Keep words that start with a colon, such as `:name`, as they are. To go back to the original text, empty **Correction** and save.

**Write in your own language.** Every course and lesson has a **Written in** field — English unless you choose another. A new lesson takes the language of its first course.

**Translate a course or a lesson** with **Translate** at the top of its edit page, so a course written in one language is useful in the others. On a **lesson**, there is a tab for every language except the one it is written in: its title, summary, lesson text and video transcript. On a **course**, **Translate** first asks what to translate — **This course** (its title and description) or **The whole course** (every lesson, each lesson's quiz and the final quiz) — then how (by hand, or a translation service if one is switched on) and into which language. The next step shows every box to read and correct before **Save translations**. With a translation service you can also choose **All languages at once**: every language is drafted and saved straight away, into empty boxes only; open **Translate** again and pick one language to read and correct them. Students see the translation in their language; wherever a box is empty they see the original. Student search finds a course by its translations too.

**Review a translation in the panel.** The panel shows courses and lessons in your own panel language (the language button, top right). With the panel in Spanish, the **Courses** and **Lessons** lists, a course's **Lessons** and **Final questions** tabs, and the edit pages show the Spanish title, description, lesson text, transcript, quiz questions and answers. A line under the page title says which language the course was originally written in. Change any of the text and **Save changes**: that updates the Spanish only, and the original stays exactly as it was. A box with no Spanish yet shows the original, as Spanish students would see it, and is not copied into the Spanish when you save. Adding, removing or reordering quiz questions and answers is done in the original's language: switch the panel back to it. Other settings (status, address, videos, quiz rules) are the same in every language. Case studies, tutorials and webinars read the same way: their lists and edit pages show your panel language, and a save changes only that language. On a case study shown in a translation, **Remove this step** only hides a step; to delete one, switch the panel to the study’s own language.

**Translate a lesson's quiz, or a course's final quiz**, with **Translate quiz** (the clipboard icon) — on the lesson's edit page for its own knowledge check, or on the course's **Final questions** tab for its final-quiz bank. **The whole course** on a course's **Translate** includes both. Pick a language, review each question and its answer options (drafted for you if a translation provider is switched on), and press **Save translations**. A question used in several courses' final quizzes translates once and reads correctly in every one of them.

---

## 2. The menu at a glance

Each item in the left menu has one job. The menu is grouped by what you are
doing: building the training (**Content**), looking after the people taking it
(**People**), seeing what came of it (**Results**), reading how it all works
(**Docs**), and the academy's own setup (**Settings**).

| Menu item | What it is for |
|---|---|
| **Dashboard** | The home screen: overall numbers, progress by partner, and who has gone quiet. |
| **Content → Courses** | Create courses and turn on the final quiz and certificate. |
| **Content → Lessons** | Add lessons to a course: a video, text, and quiz questions. |
| **Content → Case Studies** | Build, preview and publish reusable deployment playbooks for partners. |
| **Content → Webinars** | Schedule live sessions, share the join link, and add the recording afterwards. |
| **Content → Tutorials** | Standalone how-to videos, by YouTube link or uploaded file. |
| **Content → Products** | The products/modules your training is about (GARM, PTM, …) and who owns each one. |
| **Content → Media Items** | A shared image library you can reuse as lesson covers. |
| **Content → Content health** | Everything broken for students right now, each with a link to fix it. A red number beside it means something needs fixing. |
| **People → Users** | Everyone with an account, and their role. See each student's progress and certificates. |
| **People → Partners** | The organisations that integrate and resell the Pilot system. Group students and see how many are certified. |
| **Results → Certificates** | Every certificate that was issued. Preview, download, resend, correct the name, revoke, or (with the right) delete them. |
| **Results → Final quiz health** | Whether the final quiz is too easy, too hard, or about right. Admins only. |
| **Results → Quiz attempts** | Every student's quiz attempts. Give one student another attempt when they have run out. Admins only. |
| **Results → Student feedback** | What students said about every course, in one list. Admins only. |
| **Docs → Guide** | This guide, with a contents list and a search box. |
| **Docs → What's new** | Everything that has changed in the academy, newest first. Search it, filter it by category, or open it as a PDF. |
| **Settings → General** | The academy's own setup: **Profile**, **Integrations**, **Mail**, **Translations**, **Languages** and **Recycle bin** (restore deleted content — needs its own permission), as tabs across the top of the page rather than separate menu items. Profile: your own name, email and password. Integrations: add the API token for Descript, DeepL, ChatGPT, DeepSeek or Claude and switch each on (admins only). People you grant **Draft translations with DeepL** or **Draft translations with AI (ChatGPT, DeepSeek or Claude)** (under **People → Users → Extra permissions**) then find **Translate** turned into a menu — **Translate by hand** or **Translate with …** for each provider that is on. After a confirmation the Translate window opens with the empty boxes drafted for you to review; nothing is saved until you press **Save translations**. Mail: are emails arriving? Admins, and anyone given **Check mail delivery**. Translations: the wording students see, in every language — correct any of it without waiting for a developer. Admins only. Languages: add a language or change which ones are offered — needs its own permission. |

Students have their own guide on the public site: **Help**, in the account menu and at the foot of every page. Point a stuck student there first — it covers what finishes a lesson, when the final quiz unlocks, and where certificates are.

---

## 3. Quick start: from empty course to certificate

The path is always the same: **make a course → fill it with lessons → turn on the final quiz → publish it → the student passes → they get a certificate.**

### Step 1 · Create a course

1. In the left menu, click **Courses**.
2. At the top right, click **New course**.
3. Fill in the main fields:
   - **Course title** — the name, e.g. "Pilot Basics".
   - **Short description** — one or two sentences. Students see this on the course card.
   - **Slug** — the course's web address, filled in from the title. You can
     change it later: links that use the old address keep working and are sent
     on to the new one. The same goes for a lesson's slug.
   - **Duration (minutes)** — optional, but **students now see it**, so it is worth
     filling in. If you leave the course duration empty, the academy adds up the
     durations of its lessons instead. If nothing has a duration, no time is shown.
   - The other fields (level) are optional.
   - **Cover pattern** and **Cover colour** — optional. The course's cards on
     the home page, and every lesson card without its own cover, are drawn in
     this style: one picture (a route, radar rings, fuel drops…) on the colour,
     with the lesson's number in the course (**Lesson 01**, **Lesson 02**…)
     worked out automatically on the left. Each option shows a small preview.
     Give neighbouring courses different colours so the home page is easy to
     scan. A cover added to a lesson is always shown as it is. Left empty, the
     cards use dots on Pilot blue.
   - **Lessons** — optional. If the lessons already exist, click **Select** under
     **Lessons** to open the lesson table, search or filter it, tick the ones you
     want and confirm. They join the course in the order you ticked them, and you
     can reorder them on the **Lessons** tab afterwards.
4. Click **Create**.

> New courses are saved as a **Draft**. Students cannot see a draft — you publish it yourself in Step 4, once the lessons are in place.

> The course records who made it. Its **Settings** column shows a line such as "Created by Claire Martin on 4 November 2026"; a course made before this was added reads **Created by: unknown**. Duplicating a course credits whoever made the copy.

> Leave the **Final quiz & certificate** box off for now. We come back to it in Step 3, once the course has lessons.

### Step 2 · Add lessons

1. In the left menu, click **Lessons**, then **New lesson**.
2. Choose the **Courses** the lesson belongs in — one or more — and give it a title.
3. Add videos under **Videos**: click **Add video**, then choose the **Source** — **YouTube** to paste a link, or **Upload** to add a video file. Click **Add video** again for another, up to five. Students see them in the order listed; drag to reorder, or remove one with its bin icon. **A version for another language:** inside a video, under **Other languages**, click **Add a language**, pick the **Language** and add that language's video — a file for an uploaded video, a YouTube link for a YouTube one. Students reading the academy in that language get it, with **Play original audio** to switch back; everyone else gets the original. It is used before a Descript dub for the same language.
   The link must be **one video** — open it on YouTube and copy the address bar.
   Normal, Shorts and live video links all work; a playlist or channel link is
   refused, because there would be no video to show.
4. Write the lesson content in **Lesson text**.
5. Set **Duration (minutes)** — how long the lesson takes. Students see this on
   the lesson card, in the lesson list and on the course page ("32 min left"),
   and it is how they decide whether to start now or come back later. It also
   adds up into the course total when the course has no duration of its own.
6. Paste a **Video transcript** if the lesson has a video. It is worth the two
   minutes: students can read it instead of watching, someone who cannot use
   audio can still finish the training, and it is the **only** way the words
   spoken in a video turn up in student search. YouTube's own captions can be
   copied straight in.
7. Scroll to **Knowledge check (quiz)**. Click **Add question**, type the question, add answer options, and turn on **Correct** for the right one. Add as many questions as you want.
8. Leave **Status** on **Published** and click **Create**.
9. Repeat for every lesson in the course.

> New lessons are **Published** straight away — and that is safe, because
> students still see nothing until the *course* is published in Step 4. So there
> is no second step to remember.
>
> The **Lessons** list has the same **Status** column and **Publish** /
> **Unpublish** actions as Courses, for when you want to hold one lesson back
> while the rest of the course is live, or retire an old one with **Archived**.
> Unpublishing never deletes anything — the text, video, questions and student
> progress all stay.

#### Put the lessons in the right order, and reuse ones you already have

Open the course (**Courses** → **Edit**) and look at the **Lessons** tab. It
lists every lesson in that course.

- **To change the order**, drag a row by the handle on its left. The order you
  set here is the order students work through, on the course page, in the lesson
  sidebar and in "Continue where you left off". There is nothing to save.
- **To write a new lesson**, click **New lesson**. The full lesson form opens —
  text, videos and knowledge check — with this course already chosen and the
  course's language set. **Create** adds it to the end of this course and brings
  you back here; there is no need to go to **Lessons** first and pick the course
  afterwards.
- **To reuse a lesson that already exists**, click **Add existing lesson**. The
  list opens with every lesson you can add, each showing which course it comes
  from, and you can type a title or address to narrow it. Lessons already in
  this course are not listed, because they are here.
- **To find lessons with filters**, click **Browse lessons**. It opens the
  lesson table: search title, summary, tags or address, filter by **Status**,
  **Tag**, **Course**, **Created by**, **Not in any course** or **Date added**,
  tick the lessons and click **Add to this course**.
- **To take a lesson out of this course**, click **Remove from course** on its
  row. It stays in its other courses. Removed from its only course, the lesson
  is in no course: students stop seeing it, and it stays under
  **Content → Lessons** with its questions and student progress. Find these with
  the **Not in any course** filter there, and put one back with **Add existing
  lesson** on any course — that course then owns it.

> **Starting from the Lessons list instead?** Its search box looks in the title,
> summary, tags and address of every lesson, and its filters include **Tag**,
> **Created by** and **Date added**. Tick the lessons you found and choose
> **Add to course…** from the bulk actions to put them all in one course; they
> join in the order the list shows them. A **Created by** column can be switched
> on from the list's column menu.
>
> Tabs across the top of the list jump straight to **All**, **Drafts**, **Not in
> any course** or one course, each with its count. The filters are always shown
> above the table and apply as soon as you pick. The list shows 50 lessons a
> page (25, 100 or all from the page-size menu), and it keeps your search,
> filters and sort when you open a lesson and come back.

> **Wrote the lesson somewhere else?** On the lesson's own form, the last
> button in the **Lesson text** box's row of buttons, **Import a Markdown
> file**, takes a Markdown file (`.md`
> or `.txt`, up to 512 KB) and fills the box with it, keeping headings, bold,
> lists, links and tables. A first line like `# Title` becomes the lesson's
> title and a `> ` line under it the summary, if they are empty. Questions
> written under a `## Quiz` heading — `1. Question?` then `- [x] right answer`
> and `- [ ] wrong answer` lines — are added to the knowledge check. Each
> question needs at least two answers and exactly one marked `[x]`; if one does
> not, nothing is filled and the window says which question to fix. **Download
> the template** in the same window gives a file in this layout to fill in. It
> replaces what is in the text box, adds to the questions already there, and
> saves nothing until you save the lesson. Add videos and pictures afterwards.

> **A lesson does not need a course.** Under **Content → Lessons**, **New
> lesson** lets you leave **Courses** empty and choose one later. A lesson
> not in any course appears on the student **Tutorials** page, between the
> standalone tutorials and the course videos. Use the **Tags** field in the
> lesson's settings to add topic tags (fuel, sensors, video, etc.) — students
> filter by them with topic pills. A creator sees the course-less lessons
> they wrote themselves. **Deleting a course does not delete its lessons**
> either: they become **Not in any course**, and only an admin can pick those
> up.

> **A lesson can be in more than one course.** Adding an existing lesson shares
> it: it stays in the courses it is already in. It is the same lesson
> everywhere — changing its text, video or questions changes it in every course,
> and a student who finished it in one course has it finished in all of them.
> Each course keeps its own order. The course a lesson was first written in owns
> it, so only people who can edit that course can edit the lesson. You can also
> pick several courses in the lesson's own **Courses** field. If you want a
> separate copy to change on its own, use **Duplicate** on the course instead.

> You can only do this once the course exists, so on a brand-new course finish
> **Create** first and the **Lessons** tab appears.

**Screen — Knowledge check (quiz):**

| Field | Example |
|---|---|
| Question | What screen do you land on after signing in? |
| Answer + **Correct** | The Dashboard — ✅ Correct |
| Answer | The billing page |

> Each lesson has its own short quiz. A student must answer it correctly to finish the lesson. Finishing **all** lessons is what unlocks the final quiz.

### Step 3 · Turn on the final quiz

1. Go to **Courses** and open your course (click **Edit**).
2. Find **Final quiz & certificate** and turn on **Enable final quiz**.
3. Set **Pass mark (%)** — the score needed to pass. The default is 80%.
4. Optional — **Questions per attempt**: how many questions to show, chosen at random each try. Leave empty to use all of them.
5. Optional — **Max attempts**: how many tries a student gets. Leave empty for unlimited.
6. Click **Save**.
7. Open the **Final questions** tab and click **Add all lesson questions**. This fills the quiz with every question from your lessons.

**Screen — Final quiz & certificate (Course edit):**

| Field | Example |
|---|---|
| Enable final quiz | ✅ on |
| Pass mark (%) | 80 |
| Questions per attempt | empty = all |
| Max attempts | empty = unlimited |
| Certificate background (optional) | your image, or leave empty |

**Screen — Final questions (bank):**

| Question | Type | Source | Options |
|---|---|---|---|
| What screen do you land on after signing in? | Single | Getting Started | 4 |
| Which area shows your vehicles? | Single | The Live Map | 4 |
| Pick the two report types you can schedule | Multiple | Course-only | 4 |

> You can remove any question you don't want with **Remove from bank**, or write a new one with **New final question** (a final question can have one *or several* correct answers).

### Step 4 · Publish the course

Until now the course has been a **Draft** — you can see it, students cannot.

1. Go to **Courses**. The **Status** column shows where each course stands:
   **Draft**, **Published** or **Archived**.
2. On your course's row, click **Publish** and confirm.

The course is live for students straight away. Two things to know:

- A course needs at least one **published lesson** before it can be published —
  otherwise students would open an empty course. If **Publish** says *"Add a
  lesson first"*, go to **Lessons** and publish one.
- **Publish also checks for anything students would get stuck on** — a lesson
  with no quiz questions, a question with no correct answer, a final quiz with
  no questions, a YouTube link that will not play. The confirmation box lists
  what is wrong, and the course stays a draft until it is fixed.
- Changed your mind? Click **Unpublish**. The course goes back to Draft and
  disappears from the student site. Nothing is deleted — lessons, questions,
  progress and certificates all stay exactly as they were.

**Screen — Courses:**

| Course | Status | Actions |
|---|---|---|
| Pilot Quick Start | Published | Unpublish · Edit |
| Introduction to Leadership | Draft | Publish · Edit |
| Old Onboarding 2024 | Archived | Edit |

> Want to retire a course for good? Open **Edit** and set **Status** to
> **Archived**. Like a draft, it disappears from the student site, but its
> certificates and history stay intact.

> **Doing several at once:** tick the checkboxes on the left of **Courses** or
> **Lessons**, then pick **Publish** or **Unpublish** from the bulk menu that
> appears. Anything students would get stuck on is skipped rather than
> published, and you are told which ones by name, with the reason.

> To color-tag a single lesson, click the colored dot in its row on the
> **Lessons** list and pick a color — the change saves immediately. To tag
> several lessons at once, select their checkboxes, choose **Tag selected
> lessons**, select one of the color icons, then click **Apply color tag**.
> Hover over an icon to see its color.

> **Lessons get the same check.** Publishing a lesson into a course that is
> already live refuses a lesson students could not finish. Unpublishing the only
> published lesson of a live course warns you first, because students would find
> the course empty.

### Step 5 · Try it as a student

Open the public site (your address *without* `/admin`), go to the course, and finish the lessons. When every lesson is done, the **Final quiz** button unlocks. Pass it to see the whole flow for yourself.

> As an admin you can also open a **draft** course on the public site to preview
> it — a yellow bar reminds you students cannot see it yet.
>
> You can also open the **Final quiz** without finishing the lessons. An amber
> bar, **Preview: you haven't finished this course**, reminds you that students
> only reach it after passing every lesson. Passing it still issues a real
> certificate to your account.

### Step 6 · The certificate

When a student passes, the certificate is made **automatically**: a PDF with their name, the course, the date, a unique number, and a QR code. The student gets it by email and in their account. You can find every certificate under **Certificates**.

---

## 4. How to set things up

### Create and publish a case study

Use **Content → Case Studies** for a practical deployment guide that partners
can reproduce. A case study is reference material rather than a course: it does
not track completion or issue a certificate. The form is one page-wide box for
the basics, the steps and related content, with **Privacy and verification**
and **Media** below it.

1. Click **New case study** and choose the **Product** where relevant. Creators
   must choose one of their assigned products and can only manage studies for
   those products.
2. Add the **Product**, **Title** and **Slug** on one row, with the title widest,
   then the short problem statement. Next, **Industry**, difficulty, time
   estimate, sort order and status sit on one row. Relevant Pilot features sit
   beside related Academy lessons under **Related content**, at the bottom of
   the box. There is no language to choose: a new study takes the language your
   own account or the panel is set to, automatically. Use **Translate** on the
   edit page to add the other languages once it is written. A partner reads the
   translation where one exists and the original everywhere else.
3. Complete the study sections, under **Study sections**. Each one is its own
   numbered box — **Step 1 · Customer scenario and problem**, **Step 2 ·
   Desired outcome**, and so on — so it is clear where one ends and the next
   begins. Four always show, because the study cannot publish without them:
   the scenario, the desired outcome, the step-by-step configuration, and
   testing and verification, alongside a **Source or verification note** under
   **Privacy and verification** below.
4. The other five sections — prerequisites, Pilot features used, expected
   results, troubleshooting, and ways partners can adapt the solution — start
   hidden, so a quick study is not nine empty boxes to scroll past. Add one
   with **Add step** at the bottom of the list, which only offers the ones not
   already showing. Each one you add gets its own **Remove this step** link in
   its corner, which opens one confirmation with two choices: **Hide**, the
   default, only hides the box — it does not clear anything already written
   in it, and **Add step** brings it back exactly as it was — and **Delete**
   clears that step's text and pictures for good instead, which cannot be
   undone.
5. Under **Privacy and verification**, leave **Anonymized** on unless the
   customer has explicitly approved identification. Turn on **Customer
   approved** only when that approval is recorded. Use **Performance claim
   note** to record the evidence behind any measured saving, reduction, uptime
   or other quantified result. Both notes are for editors: partners never see
   them, so write them for your colleagues.
6. Add pictures to any step with the paperclip in its text toolbar, which puts
   an image inside the words. Two steps — **Step-by-step configuration** and
   **Expected results and limitations** — also have a box underneath for a
   separate gallery: paste a screenshot, drop a file, or pick one, and it shows
   beneath that step on the partner's page. Those two are the ones partners
   actually screenshot in practice; the rest keep the paperclip option only.
   Optional: add a sanitized cover image or diagram, related Academy lessons,
   and documentation links. Do not upload customer names, exact locations,
   credentials, live vehicle data or identifying screenshots.
7. Save the study as **Draft**, then use **Preview** to inspect its public page.
   The preview is available to authorized editors, but ordinary partners cannot
   open the draft.
8. Return to the Case Studies list and click **Publish**. A study missing a
   required section or source note stays a draft and the panel explains what
   needs to be completed. **Unpublish** returns a live study to Draft without
   deleting it.

Published studies appear under **Case Studies** on the public academy. Check
that the study can be found with its industry, feature and difficulty filters,
and that its related lessons and documentation open correctly.

### Edit the final quiz questions

Open the course → **Final questions** tab. Here you can **Attach lesson question** (add one existing question), **Add all lesson questions** (the plus-circle icon: add them all at once), or **New final question** (write a control question that lives only in the final). Hover an icon to see its name.

A question you write here is saved in the course's language, the same as an uploaded one, and joins the end of the bank. Nothing else about the course changes.

**To load many questions at once**, click **Upload from Excel** (the table icon):

1. Choose **Download example file**. It is an Excel file with a heading row and two example questions.
2. Replace the two examples with your own. One row is one question: the question, up to six answers (columns **Answer A** to **Answer F**), then the letter of the right answer in the last column. For more than one right answer, write the letters with commas — `A, C`.
3. Choose **Upload questions** and pick the file.

The questions are added to the bank as course-only questions, written in the course's language; the ones already there stay, and a question already in the bank is left out. If any row has a mistake — no question, fewer than two answers, no right answer — nothing is added and each mistake is listed with its row number, so you can fix the file and upload it again. One file holds up to 300 questions.

> **Careful:** a question that came from a lesson is the *same* question — editing it here also changes it inside that lesson. To only take it out of the final quiz, use **Remove from bank** (this does not delete it).

### Upload your own certificate background

Open the course → **Final quiz & certificate** → **Certificate background**. Upload a full-page image (A4, landscape). The name, course, date, number, and QR code are placed on top automatically. Leave it empty to use the standard certificate.

**The standard certificate** is the one every course prints unless it has its own background. Admins change it under **Settings → General → Certificate**: upload an A4 landscape image and save, and every course without its own background uses it from the next certificate on. Remove the image and save to go back to the built-in design. Already issued certificates keep their PDF until you press **Regenerate PDF**.

**The certificate's words** are on the same page, under **Certificate text**: **Top line**, **Title**, **Line above the name**, **Achievement** and **Bottom line**, with one tab per language — each student gets their own. An empty box uses the standard text shown in it. Click a placeholder to copy it and paste it into a line:

| Placeholder | Printed as |
| --- | --- |
| `:learner` | the student's name (it is always printed large in the middle too) |
| `:course` | the course title, in the student's language |
| `:lessons` | the number of lessons, e.g. "8 lessons" |
| `:score` | the final quiz score with its % sign |
| `:date` | the issue date |
| `:number` | the certificate number |
| `:verify_link` | the link that checks the certificate |
| `:partner` | the student's partner company |
| `:product` | the course's product |
| `:signature` | the signature image and the signer's name |
| `:signature_title` | the signer's title |

**Signature (optional)** holds the signer's name, title and a PNG of the signature. It is not on the certificate until a line uses `:signature` or `:signature_title`. **Preview** beside the form shows the certificate as you type, in your panel language. **Reset to the standard text** clears every language's own words. The verification link and QR code are always printed, bottom right.

The built-in design is issued by **Pilot Telematics**: it carries the original PILOT logo, the line "Issued by Pilot Telematics (PTY) LTD through PILOT Academy", and says which course was completed, how many lessons it has and the final score. It does not show study time.

### Build a course from an existing one

If the next course is much like one you already have, do not start from an empty
page. **Courses** → the row → **Duplicate**.

You get a new **Draft** carrying everything that makes up the course: lessons in
order with their videos and text, every quiz question and answer, and the final
quiz settings and question bank. Rename it, edit what differs, publish.

> Student progress and certificates are **not** copied — they belong to the
> course people actually took. And the copy is fully independent: editing a
> question in it never changes the original.

### Let a product owner write their own training

Product managers can maintain the training for their own product without you
handing over the whole platform. They get the **Creator** role.

There are four roles:

| Role | What they can do |
|---|---|
| **Superadmin** | Everything an admin can, plus every extra permission without ticking it (Descript included), and the only role that can make or remove a superadmin. Ordinary admins do not see superadmins' accounts. |
| **Admin** | Everything: all courses, users, partners, certificates and settings. |
| **Creator** | Courses and lessons **for their assigned products only**. Nothing else. |
| **Learner** | Takes courses on the student site. No panel access at all. |

To set one up:

1. **Products** → **New product**. Name it after the product, e.g. `GARM`.
2. **Users** → open the person → set **Role** to **Creator**.
3. A **Products / modules** box appears. Tick the products they own — one or
   several — and save.

That is it. When they sign in to `/admin` they see **Courses**, **Lessons** and
**Media Items**, holding only their own products' content. They can build
courses and lessons and publish them, exactly as you would.

What a Creator **cannot** do:

- See or edit any other product's courses or lessons — the rows are not in
  their list, and a direct link does not work either.
- Open **Users**, **Partners**, **Products** or **Certificates**.
- See the dashboard's student numbers or certificate report.
- Delete anything in bulk, reorder the course list, or delete shared media.

> Assigning a course to a product is what hands it over. A course with no
> product stays admin-only, which is where every course you already have
> starts — set the **Product / module** field on a course to pass it on.

> Need to take the rights away? Set their **Role** back to **Learner**, or
> untick the product. Their courses and lessons stay exactly as they are.

### Add a partner and a student

1. Go to **Partners** → **New partner** → enter the name → **Create**.
2. Then **Users** → **New user** → enter name and email, pick the **Partner**, and leave **Role** on **Learner** → **Create**.

Students can also sign up themselves on the site.

---

## 5. How to check things

### Find people by role

**Users** opens on tabs across the top: **All users**, **Admins**, **Creators**
and **Learners**, each with a count. Click one to see only those accounts. There
are also **Role** and **Product / module** filters if you want to combine them
with a partner.

> **Learners** is the tab that matters for reporting: every number on the
> dashboard, and the **Certified** column under Partners, counts learners only.
> Admin and creator accounts are never included — not their lesson completions,
> and not the certificates they pick up while previewing a final quiz.

### Who finished a course

Go to **Users** and open a student. The **Completed lessons** tab lists every lesson they finished. The **Dashboard** shows overall activity across all students.

The same page lists the student's **Badges**, with the date each was earned:
first lesson, first certificate, all courses done for a product, and a perfect
score (a final quiz passed on the first try with every answer right). Badges are
given automatically and cannot be edited or taken away. Students see their own
on their profile; no other student sees them.

### What students thought of a course

Open **Results → Student feedback** to read every course's feedback in one list
(admins only), or open one course (**Courses** → **Edit**) and go to its
**Student feedback** tab. Once a student finishes a course they are asked
whether it was useful, and can add a sentence. You see the verdict, who said it,
their partner and their comment. Use the **Verdict** filter to read just
the complaints, and **Course** or **Partner** to narrow it down.

> This is the one report that tells you a course is *bad* rather than *hard*.
> **Lessons students struggle with** on the Dashboard shows where people fail;
> this shows where they felt their time was wasted, and those are different
> lists.

> Students never see each other's feedback, and there are no public star
> ratings — this is training your company assigns, not a shop.

### Read the Dashboard

Administrators can use **Dashboard filters** to choose a date range, partner,
product or course. The default range is the last 30 days. Dates apply to
activity and results; product and course also narrow the content totals. The
stalled list keeps its fixed 14-day rule, while its partner, product and course
filters still apply. Creators do not see these filters or any learner data.

The home screen has these panels:

| Panel | What it tells you |
|---|---|
| The numbers along the top | Students, active students and lesson completions in the selected period, published courses and available lessons, and certificates issued with the average score. A login or learner activity counts; reminder emails and staff activity do not. |
| **Partner engagement** | Learners, active learners, lesson completions, certificates and last activity for each partner in the selected period. **Open partner** goes straight to that partner. A partner with no activity remains visible with zeroes. |
| Creator content cards | Creators see totals for Courses, Case Studies, Tutorials and Webinars in their assigned products, split into published, draft and archived. Click a card to open that list. Admins do not see these cards. |
| **Students who have gone quiet** | Started the named course, completed nothing in that course for two weeks, and has no certificate for that course. Work or a certificate in another course does not hide the row. **Send reminder** emails a link back to their next lesson, or **Open** to see the person. |
| **Lessons students struggle with** | Lessons ranked by how often students fail the quiz. |
| **Learner journey** | Unique signed-in learners who opened a course, opened a lesson, finished a lesson, finished a course and earned a certificate in the selected period. |
| **Student activity** | Unique active students as a line and lessons finished as bars for each day in the selected period. Several actions by one student on one day count as one active student, so the line shows reach rather than clicks. |
| **Most opened courses** | Which courses signed-in students opened in the selected period, finished or not. |
| **Resource engagement** | Signed-in learner actions for case studies, tutorials and webinars, including webinar joins and recording opens. Anonymous visits are not recorded. |
| **Top creators** | The people who write lessons, ranked by how many lessons they wrote — the ten most productive. Deleted lessons do not count, only accounts with the creator role are listed, and creators do not see this panel. |

> **Lessons students struggle with** is usually telling you a question is
> unclear, not that the students are weak. A lesson needs at least three graded
> attempts before it appears, and attempts still in progress do not count
> against it.

### Fix content students are stuck on

Open **Content → Content health**. It lists everything that is broken for
students right now, worst first, each with a **Fix it** link. A red number beside
**Content health** in the menu tells you there is something to fix, whichever
screen you are on. Creators see their own products only.

**What it catches:**

| Problem | What the student sees |
|---|---|
| Question with no correct answer | A quiz they can never pass, however they answer |
| Final quiz on, question bank empty | A **Final quiz** button that leads nowhere |
| Published course, no published lessons | An empty course page |
| Published lesson with no quiz | A lesson they can never mark finished |
| YouTube link that is not a playable video | A lesson with no video, where one was meant to be |

You also see these problems where you work on the content:

- **Courses** and **Lessons** have an **Attention** column, and a **Needs
  attention** filter that shows only the broken ones.
- A broken course or lesson says, under its title on its edit page, what
  students hit.
- **Publish** refuses a course or lesson students would get stuck on — see
  Step 4.
- **The bell** in the top right tells the product's creators — or the admins, if
  nobody owns the product — when a change breaks something. Whoever made the
  change is not told; they can already see it. The alert clears itself once the
  problem is fixed.

> A question with no correct answer used to be easy to create by accident —
> forget to tick **Correct** and the lesson becomes impossible. The form now
> refuses to save one, and Content health lists any that slipped through before.

### Chase a student who stopped

On **Students who have gone quiet**, click **Send reminder** on their row — or
tick several and use the bulk **Send reminders**. They get an email with a
personal link that signs them in and opens their next lesson.

The **Reminded** column shows who has already been chased. Nobody can be
reminded twice inside 7 days, no matter who clicks, so two managers working the
same list cannot double up — a bulk send simply skips anyone inside that window
and tells you how many it skipped.

> A reminder is not progress. The student stays on the list until they come back
> and finish a lesson, which is what you actually wanted.

> Reminders are recorded in the student's **Activity** tab, so you can see the
> full history: what they did, and when someone chased them.

> Every number counts **students only**. Your own account and your creators are
> never included, even though you complete lessons and pick up certificates
> while checking a course.

> Someone who finished — even long after they started — never appears in the
> quiet list. It is about outstanding work, not slow work.

### Find anything quickly

Press **Ctrl+K** (**⌘K** on a Mac) anywhere in the panel and start typing. It
searches courses, lessons and people. Each result shows its status, course or
partner underneath, so two records with the same name are still telling apart.

A number next to **Courses** or **Lessons** in the left menu means something is
still in draft and invisible to students. Hover it to see what it counts.

### Is the final quiz working?

Open **Results → Final quiz health** (admins only). A certificate says someone
knows the material; this page tells you whether the quiz behind it can tell.
Only students are counted — your own previews are left out.

| Card | What it tells you |
|---|---|
| **First-time pass rate** | Of everyone's *first* try at a final quiz, how many passed. The suggested band is **65–80%**. **Above the band**: the quiz is likely too easy, so passing says little. **Below the band**: the lessons probably don't teach what the quiz asks, or some questions are unclear. With fewer than 10 first tries it says **Too few to judge** instead of guessing. |
| **Days to certificate** | The typical (median) time from a student's first finished lesson in a course to their certificate, with the fastest and slowest. No target has been set, so watch the direction. |
| **Question difficulty** | Shows **Not measured**: the academy keeps each attempt's total score, not the answer to each question, so it cannot yet tell you which questions are the problem. |

Below the cards, **First-time pass rate by course** gives the same verdict per
course, which is where you act: a course **Below the band** is the one whose
lessons or questions to reread. **Lessons students struggle with** on the
Dashboard shows the same kind of problem for the lesson quizzes.

### What changed, and when

Open **Docs → What's new**, or click the megaphone icon beside the search box at
the top of any page. Every change to the academy is here, newest month first,
with the version you are on shown at the bottom of the left menu — click it to
come straight to this page.

Type in the **search box** to find a change by any word in it ("certificate",
"transcript", a course name). Click a **category pill** — *Added*, *Changed*,
*Fixed*, *Known limitations* — to show only that kind of change; click it again
to let the rest back in. Months with nothing left in them drop out, so what you
are looking at is only what matched.

**Sending release notes to someone without an account?** Click **PDF** on a
release's heading for just that release, or **All releases (PDF)** beside the
filters for everything. The PDF opens in a new tab, where you can read it, print
it or save it. The file always holds whole releases — the filters on screen do
not change what is printed.

> The page is the change log file itself, read fresh every time you open it.
> Whoever ships a change writes it there, which is why this page is never out
> of date.

### Who got a certificate

Open **Certificates**. Each row shows the student, their partner, the course, the score, the date, the number, and whether it is **Valid** or **Revoked**. Use the filters at the top to narrow by course, partner, or status.

### Coverage by partner

Open **Partners**. The **Certified** column shows how many members have a valid certificate out of the total — for example **4 / 10**.

### Is one certificate real?

Open your site address + `/certificates/` + the certificate number (or scan the QR code on the PDF). The page shows the name, course, date, and status — **Valid** or **Revoked**. Anyone can use it, even without logging in.

---

## 6. What to do if…

| Situation | What to do |
|---|---|
| The student didn't get the email | **Certificates** → the row → **Resend email**. They can also download it from their account. |
| A certificate was issued by mistake | **Certificates** → **Revoke**. Public check shows "Revoked". Changed your mind? **Restore**. |
| The PDF is empty or won't download | **Certificates** → **Regenerate PDF**, then **Download** again. |
| The name on a certificate is wrong | **Certificates** → the row → **Edit name**. The PDF is reprinted with the same number. Use **Resend email** if the student should get the corrected copy. |
| You want to see a certificate | **Certificates** → **Preview** opens the PDF in a new tab. Download, Resend email, Regenerate PDF, Edit name and Revoke are in the **⋮** menu at the end of the row. |
| A certificate must go completely | **Certificates** → **⋮** → **Delete**. It removes the certificate and its PDF for good: the public check finds nothing, and the student can take the final quiz again. Only admins given **Delete certificates for good** under **People → Users** see it. To keep a record, use **Revoke**. |
| Certificate emails never arrive | **Settings → Mail** says whether the academy is really sending email. **Send test email** to check. The settings themselves live in the server’s `.env`. |
| You need a list for a report | **Certificates** → **Export CSV** (open in Excel or Google Sheets). |
| You need everyone's progress, not just certificates | **Users** → **Export learner progress**. One row per student: lessons done, certificates, last activity. |
| A student ran out of attempts | **Results → Quiz attempts** → turn on the **Out of attempts, not passed** filter → **Grant another attempt** on their row. Only that student gets one more try. To change it for everyone, raise **Max attempts** on the course or lesson. |
| Students can't find a course | Check the **Status** column in **Courses**. Only **Published** courses appear on the student site — click **Publish** on the row. |
| One lesson is missing from a live course | **Lessons** → check its **Status** → **Publish**. A lesson shows up only if both it *and* its course are published. |
| A creator says their course is missing | Check the course's **Product / module** field. A creator only sees courses filed under a product assigned to them in **Users**. |
| You need to take a course or lesson offline | The row → **Unpublish**. Nothing is lost; publish it again whenever you like. |
| Something is broken for students | **Content → Content health** → **Fix it** on the row. |

---

## 7. Common questions

**Do certificates expire?**
No. They are permanent and are never removed when a course changes.

**Can a student retake the final quiz after passing?**
No. Once they pass, the certificate is issued and the final quiz is locked for them.

**Where does the name on the certificate come from?**
The student types their full name when they start the final quiz, and it is printed exactly as typed — they can also set it beforehand under **Profile** on the student site. If a certificate already has the wrong name, open **Certificates** → **Edit name**: the PDF is reprinted with the same number, and you can save the corrected name for their future certificates too.

**What if email isn't set up on the server?**
The certificate is still created. The student can download it from their account, and you can use **Download** or **Resend email** from Certificates once email works.

**Can I change the pass mark?**
Yes — per course, in the **Final quiz & certificate** section.

**How many certificates can one student get for a course?**
One valid certificate per course.

**Can I test the final quiz without finishing all the lessons?**
Yes. Admins can open and take any course's final quiz straight away (from the course page or the lesson sidebar), even without completing the lessons — handy for checking your questions and certificate. It issues a real certificate to your admin account, which you can revoke afterwards under **Certificates** if it was only a test. Students still have to finish every lesson first.

---

## 8. Words used here

| Term | Meaning |
|---|---|
| Final quiz | The test for the whole course, taken after all lessons are done. |
| Question bank | The set of questions the final quiz picks from. |
| Pass mark | The score a student needs to pass, e.g. 80%. |
| Attempt | One try at the final quiz. |
| Certificate | The PDF proof that a student passed a course. |
| Revoke | Cancel a certificate so it shows as invalid. |
| Partner | A company that your students belong to. |
| Admin | Runs the whole platform. |
| Creator | A product owner who writes the training for their own product(s) only. |
| Learner | A student who takes courses. |
| Product / module | A thing your training is about (GARM, PTM, …). A course belongs to one, and that is what decides which Creator owns it. |
| Draft | A course or lesson you are still working on. Only admins can see it. |
| Published | Live on the student site. Courses and lessons both get there via the **Publish** action in their list. |
| Archived | Retired. Hidden from students, but its content, progress and certificates stay. |

## Descript video translation

Descript translation is separate from the normal **Translate** button. The
normal button remains the way to translate course and lesson titles, summaries
and lesson text manually.

An admin first opens **People → Users**, opens the staff account, ticks **Use
Descript video translation** under **Extra permissions**, and saves. The server
must also have the optional Descript integration enabled. The right is not
included automatically with either the Admin or Creator role.

On a lesson with an uploaded video, the permitted editor can click **Translate
video** (the speaker icon, beside **Translate**), choose the upload and languages, then tick the acknowledgement that
the video will be sent to Descript and may use media minutes and AI credits.
Nothing is sent until **Start translation** is clicked. YouTube links cannot be
sent. **You do not have to wait on the page:** the window closes at once and the
work carries on in the background while anyone uses the panel, so a dub of a
few minutes finishes on its own. **Check progress** shows where it has got to.
A completed language cannot be charged twice. If a language failed, the window
says why next to it, for example a missing video file; fix that and tick it
again.

**One video at a time is the normal way**, so credits are spent only on videos
someone chose. On a **course**, **Translate lesson videos** sends every uploaded
video in its lessons at once, for the languages you tick. It needs a second
right, **Translate a whole course's videos at once with Descript**, under
**Extra permissions** (superadmins have it automatically). Videos or languages
already translated or under way are skipped and cost nothing. A finished
translation also gives the lesson's player subtitles in that language (the
**CC** button).

Portuguese is always asked for as **Brazilian** Portuguese and Spanish as
**Latin American** Spanish, by Descript and by the text engines (DeepL uses
Latin American Spanish when your DeepL plan offers it).

**Changed your mind?** While something is still under way, **Cancel
translations** (the crossed circle, on the lesson or the course) stops the
languages you tick. A step Descript has already started is not recalled, but
nothing after it is started. A cancelled language shows as failed and can be
asked for again later. To do one language at a time, cancel the others and ask
for them once the first is finished.

**Make again** (the curved arrow, on a lesson) redoes a finished dub, for
example after a wording fix. The finished version is removed, students see the
original video until the new one is done, and that language is paid for again.

**Voice and subtitles together.** **Translate video** always makes both:
Descript translates the video, speaks it in that language (the speaker's own
voice when it can copy one, otherwise a stock voice) and the academy keeps the
dubbed video and its subtitles. A learner reading the academy in that language
then hears it automatically, with **Play original audio** beside the player and
the **CC** captions available. A language already made is never charged again.
Each dubbed language is a whole extra video file, so watch the server's disk on
long lessons.

## Security: who is trying to get in

**Settings → General → Security** lists failed sign-ins and the requests the
academy turned away: **Failed sign-in** (a wrong email or password, on the
panel or the student site), **Locked out** (stopped after too many tries),
**Tampered request** (an altered request the panel refused), **Expired page**
and **Too many requests**. Pick **Today**, **7 days**, **30 days** or **90
days** at the top.

**Busiest addresses** shows the internet addresses behind most of the events,
what they tried and when. Many events from one address in a short time
usually means someone is probing. **See events** lists that address only.
To block an address, give it to the system admin: blocking is done on the
server, not in the academy.

When one address makes 20 suspicious requests within an hour, everyone who can
open Security gets a bell alert. Events are kept 90 days, then cleared. The
academy never stores passwords, only the email that was tried.

Superadmins see this tab. An admin sees it only when given **View the security
log** under **People → Users → Extra permissions**.

## Letting people download lesson videos

Admins see **Download video** under every uploaded lesson video on the student
site. To let a learner download too, open **People → Users**, open their
account, tick **Download lesson videos** under **Extra permissions** and save.
Without that right the button is absent and the player's own download entry is
hidden. Uploaded files are still served to the browser to be played, so this
keeps honest people from downloading; it is not copy protection. YouTube videos
cannot be downloaded.

## Deleting and the recycle bin

Deleting a course, lesson, final-quiz question, case study, tutorial, webinar,
product or media item **hides** it; it is not removed. It disappears from the
panel and from the student site at once, and can be brought back.

- **A deleted course** keeps its students' certificates, attempts and feedback.
  Its lessons are not deleted: one that is also in another course stays there,
  and the rest become **Not in any course** under **Content → Lessons**.
- **A deleted lesson** takes its questions out of every final quiz, and keeps
  its web address: a new lesson in the same course cannot use it. The lesson
  form says which lesson holds it; restore that one, or choose another address.
  A lesson taken out of a course holds its address there in the same way.
- **A deleted product or image** is cleared from the courses and lessons that
  used it, exactly as before.
- **Users and partners are different: deleting one is final.** Nothing of them
  is kept, so a person who asks for their data to be erased has it erased.

**To restore something**, open **Settings → General → Recycle bin**, choose the
kind of content in the row of tabs, and press **Restore** on its line. A
restored course brings its lessons back; a restored lesson brings its questions
back. A restored product or image comes back on its own — put it on the courses
or lessons again by hand.

The Recycle bin is for admins who were given the right. An admin opens the
person's account under **People → Users**, ticks **Open the recycle bin and
restore deleted content** under **Extra permissions**, and saves. Being an
admin is not enough by itself.

Nothing can be deleted for good from the panel. A deleted course, case study,
tutorial, webinar or product also keeps its web address (slug) reserved, so a
new one cannot reuse it until the old one is restored or removed from the
database.

## Translating text with DeepL, ChatGPT, DeepSeek or Claude

An admin adds each provider's API token under **Settings → Integrations** and
switches it **On** in the top corner of its card. The page groups them under
**Text translation** (DeepL, ChatGPT, DeepSeek, Claude) and **Video
translation** (Descript), and each card says where it stands: **On**, **Off —
token saved**, or **Not connected**; the **ⓘ** says what it does.

Every text provider that is on drafts translations wherever the academy has
**Translate**: courses, lessons, quizzes, case studies, tutorials and webinars.
Admins can use them straight away; anyone else needs the matching right
(**Draft translations with DeepL**, or **Draft translations with AI (ChatGPT,
DeepSeek or Claude)**, under **People → Users → Extra permissions**). They then
see **Translate** become a menu: **Translate by hand**, or **Translate with …**
for each provider that is on. After a confirmation the Translate window opens
with the empty boxes drafted; read and correct them, then **Save
translations**. Nothing is saved before that, and text already written is never
replaced.

Each card has one **Token** box. When a token is saved, the box shows its last
four characters (**••••4f2a saved**) — never the token — and the line under it
says who can use it and who added it, with **Remove**. Paste a new token to
replace it; leave the box empty to keep it. **Who can use it** decides where a
token you paste goes:

| Choice | Who it serves |
| --- | --- |
| **Just me** | Only you. It is used for you instead of the shared token, and goes when your account is deleted. Other admins never see it. |
| **All admins** | Every admin. Creators with the right do not get it. |
| **Everyone with the right** | Admins, and anyone given the matching right. |

With the box empty, **Who can use it** changes the reach of the saved shared
token. Your own token, if you added one, has its own line (**Your own token
••••…, used for you first**) and **Remove**. The switch and the model are set
once for everyone, your own token included. Descript has no **Just me**: its
translations carry on in the background with nobody signed in.

**Model.** ChatGPT, DeepSeek and Claude start on their middle model (marked
**(default)**). Pick a dearer one and the card says, in amber, how many times
more each translation costs — translating a whole course uses many tokens.

On a **course**, **Translate** asks for the provider in its first step, next to
what to translate (**This course** or **The whole course**, with every lesson
and quiz) and the language. One language goes to a review step before saving.
**All languages at once** is only offered with a provider: it drafts every
language and saves straight away, into empty boxes only — unless you tick
**Replace** — so open **Translate** again for one language to read the result.
It sends a whole course's text several times over, so it costs more.

---

*This guide is also shown inside the admin panel under **Docs → Guide**. When admin features change, we update this file section.*
