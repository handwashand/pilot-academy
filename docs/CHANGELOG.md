# What's new — Pilot Academy

A short log of changes to the academy, newest first, in plain language.
Add a new entry here whenever something visible to admins or students changes.

<!-- This file IS the What's new page. The panel reads and parses it on every
     request (/admin/changelog), so there is no second copy to keep in step.

     The headings are structure, not decoration:

       ## <Month> <Year>   starts a release and adds a card to the page.
       ### Added | Changed | Fixed | Known limitations

- **Delete a certificate for good.** Admins given **Delete certificates for good** under **People → Users** can delete a certificate from the **⋮** menu on **Certificates**. It removes the certificate and its PDF; the public check then finds nothing, and the student can take the final quiz again. The right is off for everyone until an admin ticks it. **Revoke** still keeps the record.
                           sets the category of the items under it — that is
                           what the filter pills and the coloured dots read.
                           "Limitations" and "Known issues" mean the same thing.
       ### Anything else   still renders, keeping its own heading text.

     One `-` bullet is one entry, and its wrapped lines belong to it. A section
     written as prose instead of bullets renders whole. Comments like this one
     are stripped before anything is rendered, so notes to the next editor can
     live right here. -->

## 2.2.0 — October 2026

### Added

- **A note when a video is not in your language** (7 December 2026). A student reading the academy in Spanish, Portuguese or another language, on a lesson whose video has no dub or version in that language, now sees a line under the player saying so ("This video isn't available in Español yet, so it plays in English.") instead of an English video with no explanation.
- **Superadmin role** (2 December 2026). A superadmin can do everything an admin can, has every extra permission without ticking it, and is the only one who can make or remove another superadmin. Ordinary admins do not see superadmins in **Users**.
- **Settings → Security** (2 December 2026). See failed sign-ins, lockouts, tampered requests, expired pages and rate-limited requests, with the busiest internet addresses and when they were active. A bell alert arrives when one address makes 20 suspicious requests within an hour. Events are kept 90 days; passwords are never stored. Superadmins see it, and admins given **View the security log**.
- **Leave the page while a video is dubbed** (2 December 2026). After **Start translation** the window closes at once and the dub carries on in the background while the panel is in use; you no longer need to keep pressing **Check progress**.
- **See why a video translation failed** (2 December 2026). The **Translate video** window shows the reason next to a failed language.

- **Friendly error pages** (30 November 2026). When something goes wrong, students now see a page in the academy's style and in their own language, with a way back, instead of a bare technical page: no access (403), a page that timed out (419), too many tries (429), an error on our side (500) and updating (503), next to the existing page-not-found (404). On production the server's web configuration must also be changed before these show.

- **Make a finished video translation again.** On a lesson, **Make again** redoes a finished Descript dub, for example after a wording fix. Students see the original video until the new one is done, and that language is paid for again.
- **Cancel a video translation that is still under way.** On a lesson or a course, **Cancel translations** stops the Descript languages you tick, so you can do one language at a time. What Descript has already started is not recalled, but nothing after it starts; a cancelled language can be asked for again later.
- **Renaming a course or lesson no longer breaks its links.** Change a course's or lesson's slug and every old link — shared, bookmarked or in an email — is sent on to the new address, with the rest of the link kept. The introduction course's old address, used briefly today, forwards too.
- **A lesson video in another language.** Each video in a lesson's **Videos** list has **Other languages**: add a language and its own video (an upload for an uploaded video, a YouTube link for a YouTube one). Students reading the academy in that language get it, with **Play original audio** one click away; everyone else gets the original. It is used before a Descript dub for the same language.
- **Write the certificate's words yourself.** **Settings → General → Certificate** now has **Certificate text**: the top line, title, line above the name, achievement and bottom line, one tab per language, with placeholders such as `:course`, `:score` and `:verify_link`, and a live preview. An optional **Signature** (name, title, image) is printed only where a line uses `:signature`. The score circle is no longer drawn: the score is in the text.
- **Claude translates too.** Claude joins DeepL, ChatGPT and DeepSeek under **Settings → Integrations → Text translation**, and drafts translations everywhere the academy has **Translate**.
- **A new certificate design, and one standard you can change yourself.** Certificates
  now have a cleaner framed layout with the Pilot Academy logo, a seal showing the
  final score, and the verification QR code. Admins can replace this standard design
  without any code change under **Settings → General → Certificate**: upload an A4 landscape
  image and every course without its own background uses it. A course with its own
  **Certificate background** still uses that one.
- **Lesson cards draw their own cover, numbered.** A lesson without a cover now
  gets one automatically on the course page, the home page and Tutorials: the
  course's colour and pattern, with **Lesson 1**, **Lesson 2**… taken from the
  lesson's place in the course. Reorder the course and the numbers follow. A
  cover you added to a lesson is always shown as it is.
- **Pick a cover style per course.** The course form has **Cover pattern** (18
  patterns, among them route, map pins, GPS signal, transit lines, fuel drops
  and tyre tread) and **Cover colour** (Pilot blue, amber, teal, green, violet,
  slate). Each option shows a preview. Courses without a choice use dots on
  Pilot blue.

- **Draft a course from notes with ChatGPT or DeepSeek.**
  **Content → Generate course** uses the token already saved under
  **Settings → Integrations**. Pick the provider and a model that can return
  structured text. The course is saved as a draft, with lessons and a knowledge
  check, and students do not see it until it is published. There is no second
  API key. A provider that is switched off cannot be chosen, and a model that
  cannot return structured text is not listed. On **Integrations**, an admin
  can set a default provider, allow a fallback to the other provider, and set
  a daily limit and a monthly budget. Fallback runs only when it is allowed
  and the person generating ticks it. **Generate course** stays hidden until
  an admin ticks **Draft courses with ChatGPT or DeepSeek** on that account,
  under **People → Users → Extra permissions**. Admins do not receive it
  automatically.

- **Finding lessons and building courses is quicker.**
  - **Pick lessons while creating a course.** The new-course form has a
    **Lessons** box: click **Select**, search or filter the lesson table, tick
    the lessons and confirm. They join the course in the order you ticked them.
  - **Browse lessons** on a course's **Lessons** tab opens the same table, with
    filters, for when typing a title is not enough. **Add existing lesson** is
    still there and now also matches a lesson's address.
  - **Add to course…** on the **Lessons** list: tick lessons and put them all in
    one course at once. Lessons already in it are skipped and named.
  - **Wider search** on the Lessons list and in the lesson table: title,
    summary, tags and address, including translated titles and summaries.
  - **New filters**: **Tag**, **Created by** and **Date added**, and a
    **Created by** column you can switch on.
  - Two lessons with the same address still cannot share a course; that now
    also holds for two lessons picked together.
- **Top creators on the dashboard.** Admins see a **Top creators** panel
  listing the people who write lessons, ranked by how many lessons they wrote
  — the most productive ten. Deleted lessons are left out, and only accounts
  with the creator role appear. Creators do not see this panel.
- **Every course now records who created it.** The course form's **Settings**
  column shows a line such as "Created by Claire Martin on 4 November 2026".
  Courses that existed before this release have no recorded author and say
  **Created by: unknown**; duplicating a course credits the person who made
  the copy.
- **Standalone lessons on the Tutorials page.** Published lessons that are not
  in any course now appear on the **Tutorials** page, between the standalone
  tutorials and the course videos. They can be tagged by topic (fuel, sensors,
  video, etc.) and filtered with topic pills. Each lesson keeps its knowledge
  check — completing it counts the same as any lesson — but has no course
  sidebar, no final quiz and no certificate. Admins set tags on the lesson form
  under **Settings → Tags**.
- **Course banners on lesson cards.** Admins can upload a banner image for each
  course under **Settings → Course banner** on the course form. The banner
  appears behind every lesson card for that course on the Tutorials page,
  and each card shows its step number within the course.
- **Wider student portal.** The student site's content area is wider (1280px,
  up from 1152px), giving course cards, lesson content and the tutorials page
  more room on large screens.
- **Color tags on lessons.** A small colored dot beside a lesson title on the
  **Lessons** list marks its red, yellow or blue tag. Click the dot to change it
  directly from the list — no need to open the lesson. Admins can also select
  multiple lessons and apply a color to them together using a compact picker with
  red, yellow and blue color-dot icons, choose a color and add an optional note
  in an individual lesson's edit form, and filter the list by color. Students
  never see these internal tags.
- **Popular lessons on the Tutorials page.** The Tutorials page now shows the
  20 most-completed lessons under a **Popular lessons** heading, so the page
  has content even when there are no standalone lessons or course videos. Only
  lessons with at least one recorded completion appear there, and the page
  shows the total number of videos.
- **Sentry error tracking.** Errors and exceptions are now reported to Sentry
  automatically, so issues can be spotted and diagnosed before users report
  them. An admin sets the DSN in the server's `.env` file — no panel
  configuration needed.
- **Badges for students.** A student now earns a badge for their first finished
  lesson, their first certificate, finishing every course of a product, and a
  perfect score (passing a course's final quiz on the first try with every
  answer right). They show on the student's **Profile**, in their language, and
  on the student's page under **People → Users** for admins. Nobody else sees
  them. Badges are given automatically, are never taken away, and students who
  already reached a milestone get theirs the next time they open their profile.
- **One Translate button on a course, for everything in it.** It asks what to
  translate — the course's own title and description, or the whole course with
  every lesson, each lesson's quiz and the final quiz — then how and into which
  language. With a translation service switched on you can also pick **All
  languages at once**: every language is drafted and saved straight away, into
  empty boxes only. Open **Translate** again for one language to read and
  correct the result. The separate **Translate whole course** button is gone.
- **A lesson's quiz can come from the same Markdown file as its text.** The
  Import button on the lesson text box now also reads a one-line summary and
  quiz questions written under `## Quiz`. **Download the template** in the same
  window gives a file in the right layout. A question without exactly one right
  answer is reported and nothing is filled until it is fixed.
- **The case study editing screen is tidier.** The basics, the steps and
  related content now sit in one page-wide box, with Privacy and Media below
  it, instead of four cards of mismatched widths. Product, title and slug sit
  on one row, with the title widest. Industry, difficulty, time estimate, sort
  order and status sit on one row, and Relevant Pilot features sit beside
  related lessons at the bottom of the form. A new study no longer asks what
  language it is written in — it takes the language your own account or panel
  is set to automatically, the same as the editor itself is written in. Each
  optional step's **Remove this step** opens one confirmation with two choices:
  **Hide** (the default) keeps its text and pictures — **Add step** brings it
  back exactly as it was — and **Delete** clears them for good instead, which
  cannot be undone.

- **Quiz questions translate too.** **Translate quiz** on a lesson's edit page
  covers its own knowledge check; on a course's **Final questions** tab it
  covers the whole final-quiz bank, including questions used by more than one
  course. Same drafting and review as the existing Translate button — DeepL,
  ChatGPT or DeepSeek can draft the empty boxes, nothing is stored until
  **Save translations**, and a question's answer options translate right
  alongside it.

- **Already translated? Edit, don't redo.** When a course or lesson already has
  text in a language, choosing **Translate with …** says so and keeps it for you
  to edit; only the empty boxes are drafted. Tick **Replace the existing
  translations with new drafts** if you really want fresh ones — and even then
  nothing changes until **Save translations**. **Translate whole course** does
  the same per language.

- **Translate a whole course at once.** On a course, **Translate whole course**
  opens one window for the course's own text and every lesson's: pick a language
  and either write by hand or let DeepL, ChatGPT or DeepSeek (whichever is on for
  you) draft the empty boxes, then review the course and each lesson and **Save
  translations**. Boxes that already have text are never sent or replaced, and
  only lessons written in the course's language that you may edit are included.
  With the Descript right, **Translate lesson videos** queues every uploaded
  lesson video in the course for the languages you tick, after the same
  acknowledgement; videos or languages already translated or under way are
  skipped and cost nothing. **Check progress** then moves them along a few at a
  time.

- **Arabic, and the academy reads right to left.** Arabic joins English,
  Russian, Spanish, French and Portuguese. Choosing it turns the whole student
  site around — the text runs right to left, and the arrows that say "next" and
  "back" turn with it. The admin panel turns around too. Dates and numbers stay
  in the figures you already know (1 2 3). The Help page and the admin guide are
  written in Arabic.
  Every button, label and message is written in Arabic — the student site, the
  emails, and the admin panel.
  **Two things to know.** The wording is a first translation and has not yet
  been read by a native speaker, so if a phrase sounds wrong, correct it under
  **Settings → Translations** and it changes straight away, with no deploy. And
  certificates are still issued in English for Arabic learners, because the PDF
  cannot yet shape Arabic script correctly — an Arabic certificate would print
  its letters disconnected and in the wrong order.
  Course and lesson content is separate: it stays in whatever language the
  trainer wrote it in until somebody adds an Arabic version with **Translate**.

- **Dashboard filters and partner engagement you can act on.** Administrators
  can filter learner reporting by date, partner, product and course. The old
  company percentage has been replaced by a partner table with learners,
  active learners, lesson completions, certificates and last activity, plus a
  direct link to each partner. A new learner journey shows how many signed-in
  learners opened a course, opened and finished a lesson, finished a course and
  earned a certificate. Resource engagement now covers case study and tutorial
  opens, webinar page opens, joins and recording opens. Stalled follow-up is
  course-specific, so a certificate or recent work in one course no longer
  hides a learner who went quiet in another.

- **Pictures on every step of a case study.** Each of the ten steps now takes
  screenshots two ways: the paperclip in its toolbar, for an image that belongs
  mid-sentence, and a box beneath it that accepts a paste from the clipboard, a
  file dropped on it, or a normal file pick. They appear under that step on the
  partner's page, in the order you put them. Images added inside a step are
  stored where partners can actually see them — before this they were saved
  privately and would have shown as broken.

- **The dashboard funnel and the completion count tell the same story.**
  **Learner journey** used to read every stage from the activity log, which
  only goes back to the day the academy started recording it — so an academy
  with older certificates saw no opens, no completions and a full bar of
  certificates. Each stage now also counts the learners the later stages prove
  were there, so no bar can stand taller than the one before it, and
  **Lesson completions** counts finished lessons from the record rather than
  the log. **Most opened courses** is full width like the other charts.

- **Tutorials you add yourself, by link or upload.** Alongside the lesson
  videos gathered from the courses, admins and product creators can add
  standalone how-to videos under **Content → Tutorials** — a YouTube link or a
  file you upload, the same two sources a lesson video takes. They appear above
  the course videos on **Tutorials**, each on its own page with the player. A
  tutorial cannot be published until its video actually works, and it can be
  written in any language and translated like a course.

- **Webinars: live sessions, and the recordings afterwards.** Partners see what
  is coming up with a **Join** button, and past sessions with **Watch the
  recording**. Times are shown in UTC, with the zone named, so nobody joins an
  hour late. Admins and product creators schedule them under **Content →
  Webinars**: a session needs a date and either a join link or a recording
  before it can be published, and it can be written in any language and
  translated like a course.

- **Case Studies turn proven deployments into reusable partner playbooks.**
  Partners can open **Case Studies** from the academy, search by problem or
  solution, and filter by industry, Pilot feature and difficulty. Each
  published study covers the scenario, prerequisites, Pilot features,
  configuration, testing, expected results, limitations, troubleshooting,
  adaptations and related lessons or documentation. Admins and product
  creators can prepare studies under **Content → Case Studies**, preview drafts
  privately, add sanitized media and verification notes, and publish only when
  the required sections are complete. Three anonymized starter studies are
  included as drafts for geofence arrivals and departures, overspeeding
  escalation and fuel-event investigation. Both the partner pages and the
  editor's screens read in the reader's language, like the rest of the academy.
  A study itself has **Written in** and **Translate**, exactly like a course, so
  a Russian or French author writes in their own language and the others can be
  added — search finds a study by its translations too. The source and
  performance-claim notes are for editors only and are no longer shown to
  partners.

- **The whole admin panel follows your language.** Menus, page titles, every
  form label and help text, table columns, buttons, confirmation messages,
  notifications, the dashboard, Content health, Final quiz health, Mail and
  What's new are in English, Russian, French, Spanish or Portuguese — whichever
  you pick with the language button. Statuses such as Draft and Published, the
  exported spreadsheet headings, and the alerts in the notification bell follow
  it too; an alert about a broken course is written in its owner's language.
  Anything that reads oddly can be corrected under **Settings → Translations**.

- **Emails and certificates in the student's language.** The certificate email,
  the reminder to continue and the certificate PDF itself are written in the
  language the student chose — with the course title in that language where it
  has been translated, and the date written the local way — whoever issues,
  resends or regenerates them. Someone whose language is switched off gets the
  default. The test email under **Settings → Mail** and the What's new PDF
  follow the language of the admin who asks for them.

- **Write courses in any language, and translate them into the others.** Courses
  and lessons have a **Written in** field (English by default), so French and
  Russian trainers can write in their own language. **Translate** on the edit
  page has a tab for every other language — title and description, or title,
  summary, lesson text and transcript. Students see the translation in their
  language and the original wherever none has been written, and search finds a
  course by its translations too.

- **The whole student site reads in the student's language.** Home, courses,
  lessons, the final quiz, certificates, search, profile, sign-up and invite
  pages now follow the language chosen in the top bar, or the browser's
  language: English, Russian, Spanish, French or Portuguese (Brazil). Before,
  only the top bar, sign-in and Help changed. Counts read naturally in each
  language ("5 уроков", not "5 урок"). Course and lesson text is still shown as
  written.

### Changed

- **Video dubs one video at a time** (2 December 2026). **Translate lesson videos**, which sends every video of a course to Descript at once, now needs its own permission, **Translate a whole course's videos at once with Descript**, so credits are not spent on a whole course by accident. Each lesson keeps its own **Translate video**. Superadmins have the permission automatically.
- **Latin American Spanish** (2 December 2026). Spanish is now asked for as Latin American Spanish by Descript, ChatGPT, DeepSeek and Claude, and by DeepL when your plan offers it, the same way Portuguese is Brazilian. Spanish dubs made before this may be in Spain's Spanish; use **Make again** on a lesson to redo one.
- **The student sign-in page now limits how many tries an address gets** (10 a minute), as the admin sign-in already did.
- **A clear warning when staff open a final quiz early.** Admins and creators can open a course's final quiz without finishing its lessons, so they can check it. The quiz page now says so in an amber bar, **Preview: you haven't finished this course**, on the start screen and while answering. Passing still issues a real certificate to your account. Students are unchanged: their final quiz unlocks only after they pass every lesson's knowledge check.
- **A shorter, clearer home page.** Visitors see one course to start with, the next six as cards and **See all courses** for the rest, with quick links to the courses for each audience. Signed-in students see **Your courses** (the ones they started, each with its next three lessons, which swipe sideways on a phone), **Explore courses** for the rest as compact cards, and **Completed**. Case Studies, Tutorials and Webinars sit together at the end under **More ways to learn**. On a phone the signed-in page is now a fraction of its old length, because only the courses you have started show their lessons.
- **New course and lesson covers.** Each cover pattern is now one drawn picture (a route, radar rings, a metro line, fuel drops, fields and more) instead of a small tile repeated across the card, and the lesson number sits on the left as **Lesson 01**. Every course on the academy now has its own colour and picture.
- **Case studies, tutorials and webinars in your panel language.** Like courses and lessons, their lists and edit pages now show the translation for your panel language, with a line saying which language they were written in, and **Save changes** updates only that translation. From a translation, **Remove this step** on a case study only hides a step; delete it from the study's own language.
- **A shorter card per provider on Integrations.** The switch sits in the card's header; one token box shows the saved token's last four characters, with who can use it, who added it and **Remove** under it; one **Who can use it**; and **Model**, which starts on each provider's middle model and says in amber how much more a dearer one costs per translation.
- **Tutorial and webinar forms in two columns.** The writing, video, date and links are on the left and **Settings** (status, address, language, duration) beside them, as on a course or lesson.
- **Generate course is gone.** The AI course creator on the Courses page was not needed and has been removed, with its settings on Settings → Integrations and its Extra permission on user accounts. Courses it drafted are ordinary courses and stay as they are. A saved Claude token stays on its card, under Other providers.
- **A more professional certificate.** The built-in certificate now carries the original PILOT logo and says it is issued by Pilot Telematics (PTY) LTD through PILOT Academy. It names the course, its number of lessons and the final score, and no longer shows study time. Certificates already issued keep their PDF until someone presses Regenerate PDF.
- **Choose who can use each AI token.** When you add a token under Settings → Integrations, pick **Just me**, **All admins** or **Everyone with the right**. Your own token is used for you before the shared one. Each card shows the last four characters of a token, who can use it and who added it. Tokens saved before stay available to everyone with the right, as they were.
- **Current AI models under Settings → Integrations.** ChatGPT now offers GPT-6 Luna, GPT-6.2 Sol and GPT-6.2 Astra beside GPT-4o mini and GPT-4o; GPT-4 Turbo and GPT-3.5 Turbo are gone, as OpenAI no longer offers them. DeepSeek offers DeepSeek Flash and DeepSeek V4 Pro. Claude adds Claude Fable 5.2, its most capable model. A model saved before that a provider has since retired moves to a current one by itself.
- **A warmer welcome for visitors.** The welcome box on the home page now says how many courses and lessons there are and that each course ends with a certificate, and has a **Browse courses** button beside **Start learning**.
- **Course cards on the home page look like courses.** Each course now has a cover in its own colours and pattern (or its banner, if it has one) with its lesson count, and one clear button: **Start course**, **Continue** (straight to the first unfinished lesson) or **Review course**. Visitors no longer see an empty progress bar.

- **Certificates: Preview, and a shorter row.** Each certificate now has one **Preview** button, which opens the PDF in a new tab. Download, Resend email, Regenerate PDF, Edit name and Revoke moved into the **⋮** menu at the end of the row.

- **The Lessons list is quicker to work through.** Tabs across the top jump to
  **All**, **Drafts**, **Not in any course** or any one course, with counts. The
  filters are always on screen and apply as you pick. It shows 50 lessons a page
  (25, 100 or all are one click away), and opening a lesson and coming back
  keeps your search, filters and sort.
- **A shorter home page for students.** Each course now shows three lesson
  cards, starting at the student's next unfinished lesson, with a **See all
  lessons** link to the course page. The page was very long on a phone and
  grew with every course published.
- **Claude can draft a course when its token is saved.** On
  **Settings → Integrations**, **Course generation** takes a Claude API token.
  **Content → Generate course** then lists Claude next to ChatGPT and DeepSeek,
  with Haiku, Sonnet and Opus. Claude is not used for Translate. It stays off
  until the token is saved and the switch is on.
- **Generate course follows courses already in the academy.** Each draft is
  shown two published courses, a different pair as more drafts are made, and
  matches how those courses are written. It does not copy their wording. A
  creator only supplies courses from their own products. A draft that has not
  been published is not used.
- **The Lessons list opens with the newest lesson first** instead of in sort
  order, so the lesson just written is at the top. Click the **Courses** column
  to sort the list by how many courses each lesson is in.
- **Lesson tags are now simple colors.** The **Color tag** field offers red,
  yellow and blue, with no readiness meanings attached.
- **A course description is a short summary on the home page.** A long
  description is cut off after three lines with an ellipsis, so the course card
  stays the same size however much an editor writes. The whole text is still on
  the course's own page.
- **The admin panel is a size smaller.** Text, buttons, icons, boxes and
  spacing are all slightly smaller across the panel, so more fits on screen.
  The sidebar keeps its size.
- **Settings → Integrations is easier to read.** The services are grouped
  under **Text translation** and **Video translation**, each group saying once
  who may use it, and every card shows at a glance whether it is **On**,
  **Off — token saved**, or **Not connected**. The cards in a row line up.
- **A clearer sidebar.** Group headings (Content, People, …) are small and
  light, the pages under them are easy to read, and the page you are on stands
  out in bold.
- **Smaller buttons where the label was long.** **Upload from Excel**, **Add
  all lesson questions**, **Translate quiz**, **Translate video** and **Check
  progress** are now icons; hover one to see its name.
- **Translate video always makes the voice and the subtitles.** It no longer
  asks whether to make subtitles only: each language gets the dubbed voice and
  its subtitles together.
- **New lesson on a course opens the full lesson form**, with the course already
  chosen — text, videos and knowledge check in one go — and **Create** returns
  you to the course.
- **Visitors see courses on the home page, not every lesson.** Each course shows
  how many lessons it has and links to its page. Signed-in students still see
  the lesson cards.
- **A case study's steps are numbered, boxed, and most start hidden.** On
  **Content → Case Studies**, each of the nine study sections is now its own
  bordered, numbered box — Step 1, Step 2, and so on — instead of nine fields
  running together with nothing between them. The four sections a study
  cannot publish without stay on screen; the other five (prerequisites,
  Pilot features used, expected results, troubleshooting, adaptation) start
  hidden and are brought in one at a time with **Add step** at the bottom of
  the list, so a quick study is not nine empty boxes to scroll past. Each
  added step has its own **Remove this step** link; removing one only hides
  it — nothing written in it is lost, and it comes back with its text intact
  through **Add step**. Only two steps — step-by-step configuration and
  expected results — still have a separate picture-upload box underneath,
  since those are the ones partners actually screenshot; every step still
  takes a picture through the paperclip in its own text toolbar. The whole
  **Study sections** block now spans the full width of the page, instead of
  sitting in one narrow column with empty space beside it.

- **The Dashboard now distinguishes recent activity from historical progress.**
  **Active students** means learners who signed in or worked in the academy
  during the last 30 days; reminder emails and staff activity do not inflate the
  number. Published lesson totals and partner progress now include only lessons
  that learners can actually reach through a published course. The activity
  graph now plots unique active learners as a line and completed lessons as bars,
  so repeated sign-ins by one person no longer look like wider adoption.

- **Product creators now have a useful, private Dashboard.** It summarizes their
  assigned products' Courses, Case Studies, Tutorials and Webinars by published,
  draft and archived status, with each card linking to its content list. It does
  not expose learner, company, quiz, feedback or certificate data.

### Fixed

- **Portuguese translations are Brazilian.** Descript was asked for "Portuguese (Brazil)" and wrote European Portuguese ("utilizador", "por favor"). Descript, ChatGPT, DeepSeek and Claude are now all asked for Brazilian Portuguese by name (for a dub, the words and the voice); DeepL already was. A dub made before this keeps its European wording until it is made again.
- **The Lessons list opens again.** It showed an error page on the live site (its per-course tab counts were written in a way only the test database accepted).
- **Translating lesson videos with Descript works on the live site.** Starting a translation stopped with an error, because Descript's job references did not fit the database. Ask for the language again: the attempt that failed is cleared by **Check progress**.
- **Last login is recorded for every sign-in**, including the admin panel's own login page; admins and creators showed none before.
- **The sitemap** (`/sitemap.xml`) loads again on the live site.
- **The academy on an iPhone home screen.** **Add to Home Screen** now shows the PILOT mark instead of a picture of the page.
- **The logo stays visible on a phone.** In Spanish and Arabic, and partly in French and Russian, the **Log in** and **Register** buttons left no room for the PILOT ACADEMY logo on a phone, and it shrank to nothing. On a phone they now sit behind one person icon in the top right, like the menu a signed-in student has. From tablet width up nothing changes.
- **Lessons fit a phone screen.** On a phone, a lesson page in a course was wider than the screen whenever a lesson in its list had a long title, so the text ran off the right edge. It now fits. The Help and case study pages got the same fix, and on a phone the logo in the top bar and **Remember me** on the sign-in page are easier to tap.
- **Translating with DeepSeek works again.** DeepSeek retired the model names the academy used on 24 July 2026, so its drafts failed. It now uses DeepSeek Flash.
- **Tokens stay out of the page.** If saving the Integrations page was refused, tokens typed into other cards could stay in the page's data until a reload. They are cleared now.
- **Lesson pages fit a phone screen.** A lesson containing a table made the
  whole page slightly wider than a phone, so it slid sideways. Long words and
  web addresses in lesson text now wrap too.
- **The search box is full height on a phone.** On the home page it had shrunk
  to half the height of the Search button; it is now easy to tap.
- **No more scrollbars in the panel.** The bar down the right of the page is
  gone, and the menu on the left no longer keeps an empty strip for one, so
  the rows have the same margin on both sides. Pages and the menu still scroll
  with the mouse wheel, the trackpad or the keyboard.
- **Dashboard cards show that they are loading.** Charts and tables further
  down the dashboard load when you scroll to them. Until then they showed as
  empty white boxes, which looked broken. They now show a faint outline with
  a soft shimmer, at about the size of the card that replaces it, so the page
  no longer jumps.
- **Clearer icons.** Each icon in the panel now means one thing:
  **Languages** has a globe (the 文A icon is for Translations and Translate),
  **Quiz attempts** has a list, so it no longer looks like the Translate quiz
  button, and **Student site** in your account menu has an "open" arrow instead
  of the certificates cap.
- **Generate course moved out of the sidebar.** It is now a small sparkle icon
  at the top of **Courses**, beside **New course**, named when you hover it.
  Only accounts allowed to draft courses see it.
- **A tidier dashboard.** It is laid out in two columns instead of one long
  stack, so it is about half as long: student activity beside the learner
  journey, most opened courses beside resource engagement, certificates beside
  top creators. **Active students**, **Lesson completions** and **Certificates
  issued** now show a small trend line for the selected period, and the figures
  at the top appear straight away. **Certificates issued by course** lists only
  courses that issued one.
- **The # column on the Lessons list shows a lesson's real place in its
  course.** It used to show a number that stayed 0 for many lessons and did not
  change when you reordered a course's **Lessons** tab. It now reads the order
  from the course itself; hover the number to see which course. A lesson in no
  course shows a dash instead of 0.
- **New lessons go to the end of their course.** The lesson form's **Order**
  box is now empty to start with, and a lesson saved with it empty takes the
  next place in its course. Before, every new lesson was given order 0, so
  several lessons shared the same number and showed in no fixed order. Type a
  number to choose a place yourself. Lessons that already shared a number have
  been renumbered 1, 2, 3… in each course, in the order they already showed;
  where two were tied, the one created first comes first. Drag them on the
  course's **Lessons** tab if you want a different order.
- **A final question written in the panel is saved in the course's language.**
  **New final question** on a course's **Final questions** tab now writes the
  question in the language the course is written in, as the Excel upload
  already did. Before, it was stored as English, so a student reading a course
  in another language met that question in English. New questions also land at
  the end of the bank rather than at the top.
- **The Tutorials page opens again.** A type mismatch in its standalone-lesson
  tag checks had caused an error page, even when there were no standalone
  lessons. The page now loads with or without tagged lessons, and uncompleted
  lessons no longer appear under **Popular lessons**.
- **Translations now show in the admin panel, so reviewers can check and
  correct them before a course goes out.** With the panel in another language,
  the course and lesson lists, a course's tabs and the edit pages show the
  translated titles, text, quiz questions and answers. A line under the title
  says which language the course was originally written in. Saving there
  changes only that translation; switch the panel to the original's language to
  see or edit the original.
- **Saving a lesson no longer fails with a database error when its address is
  already held by a hidden lesson.** A deleted lesson, or one taken out of the
  course, still holds its web address in that course. The lesson form now names
  that lesson and says to restore it or choose another address. **Add existing
  lesson** checks the same thing.
- **A failed action shows "Something went wrong" instead of an error page**, in
  the reader's language, on a server set up for production (`APP_DEBUG=false`).
  The details go to the server's log, not the screen.
- **Older lessons with an uploaded video save again.** A lesson made before
  the Videos list, with an uploaded file, showed an error page on **Save**.
  It now saves, and its video is kept in the list.
- **Long or richly formatted lesson text no longer causes an error.** Text
  with tables or lists inside lists could show an error page while you were
  typing or saving.
- **A case study's industry and time estimate now translate.** They used to
  always show in the language the study was written in, even when every other
  field had been translated. **Translate** on a case study now includes them,
  so once an editor adds the translation a partner reading in that language
  sees it there too.

- **Clearer wording for a case study's privacy status.** The sidebar used to
  say "Anonymized" or "Customer approved" with no explanation; it now reads
  "Customer details anonymized", "Published with the customer's approval", or
  "Not reviewed with the customer yet".

## 2.1.5 — September 2026

### Added

- **Final quiz health** (**Results → Final quiz health**, admins only) tells you
  whether the final quiz is doing its job. **First-time pass rate** is judged
  against a suggested 65–80% band — above it the quiz is likely too easy, below
  it the lessons probably don't teach what it asks — with a verdict per course,
  and **Too few to judge** until there are 10 first tries. **Days to
  certificate** shows the typical time from first lesson to certificate. Staff
  previews are left out of both.
- **The student home page always says what to do next.** The card at the top
  used to disappear the moment a student finished their last lesson — exactly
  when the final quiz unlocked, and nothing said so. It now reads **Your final
  quiz is ready**, with the pass mark and attempts left. A student who has just
  signed up sees **Start here** and the first lesson, instead of "welcome back".
- **Students can see their own progress.** Signed-in students get a **Your
  progress** card on the home page: courses in progress, completed, and
  certificates — plus their **last final quiz result**, which used to show once
  after submitting and then vanish. A failed attempt says how many tries are
  left, or to contact an administrator when there are none.
- **A Help page for students.** **Help** (the **?** in the top bar, on every
  page, logged in or not) explains how the academy works: what finishes a
  lesson, when the final quiz unlocks, where certificates are, and what to do
  when something will not finish. It is readable on a phone, with a contents
  list at the top.
- **What's new as a PDF** — one release from the **PDF** link on its heading, or
  everything from **All releases (PDF)** beside the filters. It opens in a new
  tab to read, print or save. For sending release notes to people without a
  panel account. The filters on screen do not change what goes into the file.
- **What's new is one click from any page.** A megaphone icon beside the search
  box at the top of the panel opens it. It is still under **Docs** too.
- **Edit your own profile.** Open the account menu (your initials, top right) →
  **Profile** to change your name, email or password. Creators could not change
  their own password before, because they have no access to **Users**.
- **Search the guide.** **Docs → Guide** now has a contents list beside it and a
  search box that hides the sections that do not mention what you typed.
- **Students have a profile.** The account menu — their initials, top right —
  opens **Profile**, where students change their name and email and set the
  **name printed on their certificates**. Students who signed in with a personal
  link have no password yet and can **set one** there; changing an existing
  password asks for the current one.
- **Content health** (**Content → Content health**) lists everything broken for
  students right now, each with a **Fix it** link, with a red count in the menu
  on every screen. The same problems are flagged in an **Attention** column and a
  **Needs attention** filter on Courses and Lessons, and under the title of the
  course or lesson itself.
- **The bell tells content owners when something breaks.** When a change leaves
  a course broken for students, the product's creators — or the admins, if nobody
  owns the product — get an alert with a link to fix it. It clears itself once
  the problem is fixed.
- **Give one student another attempt.** **Results → Quiz attempts** lists every
  student's attempts, with a filter for students out of attempts who have not
  passed and **Grant another attempt** for one person. A count in the menu shows
  how many are waiting. Before, the only option was raising Max attempts for
  everyone.
- **Settings → Mail** says plainly whether the academy is really sending email —
  the default setting only writes it to a log — and sends you a test email.
- **Correct the name on a certificate.** **Certificates → Edit name** reprints
  the PDF with the same number, and can save the corrected name for the student's
  future certificates. This used to need a developer.
- **Guide is in the admin account menu too** (your initials, top right).
- **Student site in the admin account menu**, to see the academy the way
  students do.
- **Lessons can carry several videos.** In the lesson editor, each video has a
  **YouTube** or **Upload** source selector, and you can add up to five video
  entries. The student lesson page renders each saved video in order.
- **A language button in the top right corner of every student page.** Like
  the one in the admin panel — the current language code, such as **EN** —
  it sits at the right-hand end of the header at every width, on a phone too,
  and opens a short list of languages. The languages are also listed at the
  foot of every page.
- **All student feedback in one list** — **Results → Student feedback**, with
  filters by verdict, course and partner.
- **A language button in the admin top bar.** It shows the current language
  code (such as **EN**) and opens a short menu of languages. The choice is saved
  to your account, so the panel and the student site both follow it.

### Changed

- **Certificates now live in the account menu.** The separate certificate link
  beside your avatar repeated the same destination and crowded the student top
  bar. Open your account menu and choose **Certificates** instead; the page and
  all downloads work as before.
- **The admin menu is more compact.** The sidebar had grown to nineteen items
  across six groups and ran off the bottom of a normal screen, so you had to
  scroll the menu to reach **Docs** and **Settings**. The rows are shorter and
  sit closer together, the gaps between groups are smaller, and the labels and
  icons are a little smaller — around a quarter less height, so the whole menu
  is on screen at once with nothing to scroll.
- **The dashboard is down to two colours.** Blue carries the ordinary numbers,
  and amber marks only what wants your attention: lessons students keep failing,
  learners who have gone quiet and have not been reminded, and the reminder
  buttons themselves. The line under each headline figure is one quiet grey, so
  the top row reads straight across.
- **The left menu is grouped by what you are doing**: **Content** (Courses,
  Lessons, Products, Media Items), **People** (Users, Companies), **Results**
  (Certificates, Final quiz health) and **Docs** (Guide, What's new). Nothing was
  renamed and every screen keeps its address.
- **YouTube lessons use YouTube's privacy-enhanced player.** No tracking cookie
  is set until the student presses play, and the end of a video only suggests
  videos from the same channel — not whatever YouTube would recommend next.
- **The top bar fits on small phones.** With Help added, the student site's
  header stays on one line down to 360px wide, and **Log in**, **Log out** and
  **Register** are now comfortable to tap.
- **Content needing attention is no longer on the Dashboard.** It moved to
  **Content health**, where its menu count is visible from every screen.
- **Publishing checks for problems first.** **Publish** on a course — and on a
  lesson going into a live course — refuses anything students would get stuck on
  and says what, in bulk too. Unpublishing the last lesson of a live course warns
  first.
- **The student site shows the full PILOT ACADEMY logo** in its top bar, the
  same as the admin panel, and a student's name and **Log out** moved into the
  account menu.
- **Certificates has no count in the menu any more.** It showed the total issued,
  which nobody needed to act on.

### Known limitations

- **The bell does not notice changes to a final quiz's question bank** made with
  Attach or Detach on the Final questions tab. Content health still lists the
  problem.

### Fixed

- **A YouTube link that is not a video no longer saves silently.** A playlist,
  channel or Vimeo link used to save without complaint and leave the lesson
  with no video at all. The lesson form now refuses it and says what to paste
  instead. **YouTube live links** (`youtube.com/live/…`) used to be one of the
  casualties and now play.
- **Links saved before this fix are listed** under **Content → Content health**,
  as *YouTube link that is not a playable video*, each with a link straight to
  the lesson.

## 2.1.0 — September 2026

### Added

- **Deleted content can be restored.** Deleting a course, lesson, final-quiz
  question, case study, tutorial, webinar, product or media item now hides it
  instead of removing it. **Settings → General → Recycle bin** lists what was
  deleted, by kind, with a **Restore** button. It is for admins who are given
  **Open the recycle bin and restore deleted content** under **People → Users →
  Extra permissions**. Users and partners are the exception: deleting one is
  still final.
- **Deleting a course no longer deletes its lessons.** They stay under
  **Content → Lessons** as **Not in any course**, and the course's
  certificates, quiz attempts and feedback are kept too.
- **A lesson can be written before it has a course.** **New lesson** under
  **Content → Lessons** no longer insists on a course; choose one now or
  later. Students see the lesson once it is in a published course.
- **A lesson's text can be imported from a Markdown file.** On the lesson
  form, the last button in the **Lesson text** box's row of buttons — **Import
  a Markdown file** — takes a `.md` or `.txt` file and fills the box with it — headings, bold, lists, links and
  tables kept. A first line like `# Title` names the lesson when it has no
  title yet. Nothing is saved until you save the lesson; videos, pictures and
  the knowledge check are added on the lesson as before.
- **A course's final quiz can be uploaded from an Excel file.** On the
  course's **Final questions** tab, **Upload from Excel** offers an example
  file to download and fill in — one row per question, with its answers and
  the letter of the right one — and adds every question in it to the bank at
  once. If a row has a mistake nothing is added, and each mistake is listed
  with its row number. Writing questions by hand works as before.
- **Any lesson can be removed from a course.** **Remove from course** on a
  course's **Lessons** tab used to be missing for a lesson that was only in
  that course, so one added by mistake could not be taken out. It is now on
  every lesson. A lesson removed from its only course is kept under
  **Content → Lessons**, in no course and hidden from students, with its
  questions and student progress; the new **Not in any course** filter finds
  it, and **Add existing lesson** puts it back in a course.
- **A privacy policy**, in the footer of every page — Pilot Telematics' own
  company privacy policy, since Pilot Academy is one of its Services and
  that policy already covers it: what personal data is collected, why,
  your rights, how it may be shared, and how to reach the company about it.
- **A friendlier page when a link is broken or out of date.** Instead of a
  bare error, a page that looks like the rest of the academy, with a way back
  to Home or the course catalogue.
- **A profile photo**, for admins, creators and learners alike. Upload one
  from your Profile page (Settings → Profile for staff, account menu →
  Profile for everyone); it replaces your initials everywhere they show.
  JPG or PNG, up to 2 MB.
- **Lesson videos dubbed into other languages.** With Descript on, **Translate
  video** on a lesson (and **Translate lesson videos** on a course) now asks
  what to make: **Voice** — the video dubbed in that language — or **Subtitles
  and transcript only**. A dubbed video is made once, saved in the academy, and
  played automatically for anyone reading the academy in that language, with
  **Play original audio** one click away. Descript uses the speaker's own voice
  when the video has one it can copy, otherwise a stock voice. A voice uses more
  AI credits than subtitles, and each dubbed language is a full extra video file
  on the server.
- **Download a lesson video.** Admins get a **Download video** button under each
  uploaded lesson video. A learner gets it only when an admin ticks **Download
  lesson videos** for their account under **People → Users → Extra
  permissions**; without it, the player's own download entry is hidden too.
  YouTube videos cannot be downloaded.
- **Subtitles on translated lesson videos.** When Descript has translated an
  uploaded lesson video, the player now offers that language's subtitles under
  the **CC** button, and switches them on by itself when the page is in that
  language. The subtitle files are the ones the academy saved when the
  translation finished, so watching never calls Descript.
- **Add the Descript and translation tokens in the panel.** A new **Settings →
  Integrations** page (admins only) takes the API token for Descript, DeepL, ChatGPT and DeepSeek, each with a
  switch to turn it on. The token is stored encrypted and is never shown again;
  leave the box blank to keep it, or tick **Remove the saved token**. Once a
  provider is on, anyone an admin has given **Draft translations with DeepL** or
  **Draft translations with ChatGPT or DeepSeek** (under **People → Users →
  Extra permissions**) finds **Translate** on a course or lesson turned into a
  small menu: **Translate by hand**, or **Translate with DeepL / ChatGPT /
  DeepSeek** — only what is switched on for them. After a confirmation the
  Translate window opens with the empty boxes drafted, for the editor to read and
  correct — nothing is saved until **Save translations**, and text that is
  already there is never replaced.
  Typing translations by hand works exactly as before. A DeepL key already set
  in the server's `.env` keeps working until one is saved here. A Descript
  token saved here connects lesson video translation the same way (the lesson's
  **Translate video** button still needs the per-account right), and its switch
  there turns the connection on or off.
- **Descript video translation is an assignable right.** Enabling the Descript
  connection on the server no longer gives every editor its credit-using
  controls. An admin chooses each permitted account under **People → Users →
  Extra permissions → Use Descript video translation**; the right is not part
  of the Admin or Creator role automatically. Starting a translation opens a
  confirmation that names the video upload and possible media-minute and AI
  credit use, and nothing is sent until the editor accepts it. The normal
  **Translate** button remains separate for manually translating lesson text.
- **Write a lesson without leaving the course.** The course's **Lessons** tab
  now has **New lesson** beside **Add existing lesson**. Give it a title and a
  web address and it joins the end of that course, written in the course's
  language — no more going to **Lessons**, creating one, and picking the course
  back again. Open it with **Edit** when you are ready for the content, the
  videos and the knowledge check. **Add existing lesson** now opens with the
  lessons you can add already listed, each showing which course it comes from,
  instead of an empty box that only filled in once you typed; lessons this
  course already has are left out.
- **A top bar with the four things partners come for.** **Courses** is a
  catalogue of every published course, with a search box and filters for level
  and who the course is written for. **Case Studies** is beside it, then
  **Tutorials** — every lesson video in the academy gathered under its course —
  and **Webinars**. The home page is unchanged: it stays your own starting
  point, with where you left off at the top. Help moved into the account menu
  and stays in the footer of every page.
- **Forgot your password? Set a new one yourself.** Both login pages — the
  academy and the panel — now offer **Forgot password?**. Give the address you
  sign in with and a link arrives, written in your language, good for one hour
  and one use. The page says the same thing whether or not the address has an
  account, so it cannot be used to find out who is a customer.
- **Someone other than an admin can check whether emails are arriving.**
  **Settings → Mail** now opens with the question it answers — not getting
  emails? — and a test you send yourself. Admins still see it, and an admin can
  now hand **Check mail delivery** to anyone else under **People → Users →
  Permissions**, so a support colleague can answer "did that certificate email
  go out?" without being made an admin of the whole academy. The settings
  themselves stay in the server’s `.env`, out of the panel.
- **Translations read across, not down.** **Settings → Translations** now
  shows one row per line of text with a column for each language, so you can
  see at a glance where a wording is still the shipped one — or missing. Click
  the cell in the language you want to fix. Searching still finds a line by
  words from any language.
- **One lesson in several courses.** On a course's **Lessons** tab, **Add
  existing lesson** now shares the lesson instead of moving it out of its old
  course, and the lesson form has a **Courses** field. It is the same lesson in
  each course — one set of questions, and a student who finishes it once has it
  finished everywhere — while each course keeps its own order. **Remove from
  course** takes it out of one course only.
- **Every admin can correct translations** under **Settings → Translations**.
  Search for the words students see, in any language, type the correction and
  save; it shows on the student site straight away. Clear it to go back to the
  original text. Before, the page needed a special permission and did not list
  the student site's text at all.

### Changed

- **A new lesson's web address keeps up with its title.** In the **New
  lesson** window on a course, retyping the title now updates the address
  too, until you type an address of your own.
- **The course and lesson forms are laid out in two columns.** The writing —
  title, description, videos, lesson text, questions — is on the left, and a
  **Settings** box on the right holds status, language, web address, order,
  duration and the rest. The same fields as before, in a shorter page with
  no small field stretched across the whole screen.
- **Sign in, Register, Join and the password pages are minimal now.** No
  site header or footer nav competing with the form — just the logo above
  it, a language switcher, and Help/Privacy below. The forms themselves
  are unchanged.
- **Every password box has a show/hide eye icon**, on sign in, registering,
  and setting a new password.
- **"Wrong email or password"** replaces the old "These credentials do not
  match our records." A failed sign-in still never says which one was
  wrong — that stays deliberately vague.
- **The Help page is easier to get around.** It uses the full width of the
  page, and the list of topics stays beside what you are reading as you
  scroll, so you can jump to another topic without going back to the top. On
  a phone the list sits above the topics. Each topic is numbered.
- **The footer no longer repeats "Training on the go."** Just Help and
  Privacy, on every page.
- **Settings is now one click, not four, and clicking a tab no longer
  reloads the page.** The sidebar's Settings group is a single **Settings**
  row; **Profile**, **Integrations**, **Mail**, **Translations** and
  **Languages** are tabs across the top instead of four separate sidebar
  links, and switching between any of them (or anywhere else in the panel)
  now swaps only the content — the sidebar and top bar stay put. Nothing
  about any of those screens changed — only how you get to them.
- **A provider's model is now a dropdown**, not a typed-in box — ChatGPT and
  DeepSeek's **Integrations** cards read the same way as the two beside them.
- **The sidebar's own text is a touch smaller, and pages sit a little tighter
  against the edges.** A quieter, more compact feel; the spacing inside cards,
  tables and forms is unchanged.
- **The admin sidebar is slightly narrower on desktop.** Navigation rows are
  shorter horizontally, leaving more room for the page. Row height, group
  spacing and the mobile menu are unchanged.

### Known limitations

- **Final quiz health cannot say which questions are the problem.** The academy
  keeps each attempt's total score, not the answer given to each question, so
  the page shows *Question difficulty* as **Not measured** rather than guessing.

### Fixed

- **Brazilian browsers get Portuguese.** A browser set only to Portuguese
  (Brazil) was shown English, because its language code was not recognised.
- **The browser icon now keeps the existing Pilot mark while refreshing after
  deploy.** The public site and admin panel point to versioned favicon URLs so
  cached old icons are refreshed without changing the logo artwork.
- **The admin panel opens on PostgreSQL again when the notification bell is on.**
  The notification payload is now stored as JSON, so Filament can count unread
  alerts without a database error.

<!-- For contributors, not for the panel: this section explains how the page
     itself works, which is our business rather than an admin's. It stays in
     this file and is stripped before anything is rendered — see
     Changelog::parse(). Keep notes like this inside a comment.

### What's new is now a filterable list

**This page is built from `docs/CHANGELOG.md` itself**, read fresh on every
visit. Whoever ships a change writes it in that one file and it appears here —
there is no second copy to update and no way for the two to fall out of step.

**Search the box** at the top to find a change by any word in it, and **click a
category pill** to narrow to just the additions, the fixes, or the known
limitations. Months with nothing left in them drop out of the way rather than
sitting there empty.
-->

## 2.0.0 — September 2026

### Videos remember where you stopped, and can be read instead of watched

**A video picks up where the student left it.** Someone interrupted 18 minutes
into a 25-minute video used to start again from the beginning. Their place is
saved to their account, so it follows them to another device. Being near the end
starts the video fresh, since that means they had finished.

**Lessons can now carry a transcript.** Add one in **Lessons** → **Video
transcript** (paste the captions from YouTube if you have them). Students get a
**Transcript** panel under the video they can open and read instead of watching
— which also means someone who cannot use audio can still complete the training.

**It also makes videos searchable.** Until now the words spoken in a video
matched nothing; student search now looks inside transcripts too.

### Tell us what you thought of a course

When a student finishes every lesson, the **Course complete** card asks whether
the course was useful — a thumbs up or down and an optional sentence.

Read it in **Courses** → **Edit** → **Student feedback**, with the student, their
partner company and what they wrote. Filter by verdict to see the complaints on
their own.

> **Students never see each other's feedback**, and there are no public star
> ratings. The dashboard could already tell you which lessons students *fail*.
> This answers the different question of which ones they found useless.

### Order lessons by dragging them, and reuse ones you already have

Open a course (**Courses** → **Edit**) and there is now a **Lessons** tab.

**Drag the rows to set the order.** That order is what students work through —
the course page, the lesson sidebar and "Continue where you left off" all follow
it. Nothing to save.

**Add existing lesson** moves a lesson you already wrote into this course,
searching by name and showing which course it sits in now.

> A lesson belongs to one course only, so this is a **move, not a copy** — it
> leaves the course it was in. Its video, text, questions and students' progress
> all move with it. To reuse material in two courses, **Duplicate** the course
> instead.

Creators only ever see and move lessons from their own products.

### The student site carries the real logo

The **log in**, **register** and **start learning** pages now open with the full
**PILOT ACADEMY** logo above the form, the same size and treatment as the admin
sign-in page — so both front doors look like the same product.

In the header, "Academy" is no longer blue. That blue made sense when the mark
was blue; since the mark turned amber the two had been fighting each other. The
name is now one colour and the amber mark carries the accent.

### The version is on screen

The bottom of the left menu now shows which version you are on, e.g. **v2.0.0**.
Click it to come straight here and read what changed.

### Six improvements to the student site

**Students can see how long things take.** Courses and lessons now show their
running time — on the home page, the course page, the lesson list and the lesson
itself — and the course page shows how much is **left**, e.g. "3 / 8 lessons ·
32 min left". Someone with fifteen minutes before a shift can now tell whether
to start.

> **This needs you to fill it in.** Right now most lessons have no duration set,
> so no time is shown. Add **Duration (minutes)** when you write a lesson. Leave
> the *course* duration empty and the academy adds its lessons up for you.

**A search box.** Students can search courses and lessons by name from the home
page. Only published material is ever returned — drafts stay invisible.

**A better video player for uploaded videos.** Speed controls (Normal, 1.25×,
1.5×, 2×) for people re-watching to revise, and the volume and speed a student
picks are remembered for the next lesson. YouTube lessons already had this.

**Quizzes say what they cost before you start.** The knowledge check now shows
"5 questions · 10 min limit · 2 attempts left" up front, instead of springing
the timer and attempt limit on someone after they begin.

**Finishing a course means something.** Completing the last lesson used to drop
students back on the home page with no acknowledgement. They now get a **Course
complete** card with what they finished, their certificate if there is one, and
the next course to take.

**It can be used without a mouse or with a screen reader.** A skip link, proper
labels on progress bars, and text alternatives everywhere a ✓ or a colour was
the only signal — so a student who uses a screen reader can complete training
their employer requires.

### Two fixes for students on phones

**Certificates can be opened on a phone again.** The link was there on a laptop
but disappeared on a narrow screen, so a student who had earned a certificate
had no way to reach it from their phone. The header now shows a 🎓 on small
screens and the full **Certificates** link from tablet size up.

**Uploaded lesson videos no longer take over the screen on iPhones.** They used
to jump to full screen the moment a student pressed play, hiding the lesson and
the quiz underneath. They now play in place, as YouTube lessons already did.

### A a tidier menu


The logo now reads **PILOT ACADEMY**, not just **PILOT** — in the admin panel,
on certificates and in the emails the academy sends. "ACADEMY" sits under the
Pilot wordmark in grey, the same way the other Pilot products write their name
(PILOT Video, PILOT IOT, PILOT Autoconductor), so the academy looks like part
of the family rather than a separate thing.

On the **sign-in page** the logo is now bigger than the **Sign in** heading, so
the brand leads and the heading reads as the label it is. The logo also shows
correctly in dark mode — until now the colour and white versions were both drawn,
one on top of the other, and neither was the size it was meant to be.

In the left menu, **Changelog** is now called **What's new**, and every section
has its own icon instead of five sharing one.

### Nudge students who have gone quiet

The **Students who have gone quiet** panel now has a **Send reminder** button on
each row, and a bulk version for chasing several at once. The student gets an
email with a personal link that signs them straight in and drops them on the
page showing their next unfinished lesson — no password to remember.

The panel also shows a **Reminded** column, so you can see who has already been
chased and when. Nobody can be reminded twice within 7 days, whoever clicks: a
bulk send skips anyone still inside that window and tells you how many it
skipped. Reminders appear in a student's **Activity** tab alongside their
lessons.

Being reminded is not progress, so a student stays on the list until they
actually come back and finish something.

## August 2026

### Students can pick up where they left off

The student home page now opens with a **Continue where you left off** card: the
next unfinished lesson in the course they are partway through, with a progress
bar and a **Resume** button. It appears only once someone has started something
and disappears when they finish. It works for signed-out visitors too, whose
progress is kept in their browser session.

### Export learner progress to a spreadsheet

**Users** → **Export learner progress** downloads a CSV: name, email, partner,
lessons completed, valid certificates, last activity, last login and join date.
Learners only, and revoked certificates are not counted.

### What students actually open

A **Most opened courses** chart shows which courses students opened over the
last 90 days. Certificates only tell you what people finished; this shows what
drew them in, including a course everyone starts and nobody completes.

### Copy a whole course in one click

**Courses** → the row → **Duplicate**. You get a new **Draft** with the same
lessons, videos, text, quiz questions and answers, and the same final quiz
settings and question bank — ready to edit into the next course rather than
built from scratch.

What is _not_ copied: student progress, quiz attempts and certificates. Those
belong to the course people actually took.

The copy is genuinely separate — editing a question in it never changes the
original — and it keeps the same product, so the creator who owned the original
owns the copy too.

### Publish or unpublish several at once

Tick the checkboxes in **Courses** or **Lessons** and use **Publish** or
**Unpublish** from the bulk menu. Setting up a new course no longer means
clicking through its lessons one at a time.

Bulk publishing a course still respects the rule that protects students: a
course with no published lesson is skipped rather than published empty, and you
are told by name which ones were left behind.

### Is the academy being used?

A new **Student activity** chart shows lessons finished and sign-ins per day
over the last 30 days. The panel could tell you totals before, but never
whether things were picking up or going quiet.

### The panel now warns you when content is broken

Four things could quietly break a course with nothing in the panel saying so.
A **Content needing attention** panel appears at the top of the dashboard when
any of them is true, with a link straight to the fix:

- A **question with no correct answer ticked**. Grading can never succeed, so
  the student is stuck on that lesson however they answer. Saving a question
  without a correct answer is now refused outright.
- A course whose **final quiz is on but has no questions** — students who finish
  every lesson reach a dead button.
- A **published course with no published lessons** — an empty course page.
- A **published lesson with no quiz** — it can never be marked finished, which
  also blocks the final quiz.

The panel is not shown at all when there is nothing wrong. Creators see only
their own products' problems.

### Which lessons students struggle with

A new **Lessons students struggle with** panel ranks lessons by how often
students fail their quiz, worst first. A high fail rate is usually a confusing
question rather than a weak student, so treat it as a list worth rereading.

Only graded attempts count — an attempt still in progress is not a failure —
and staff attempts are excluded, as everywhere else. A lesson needs at least
three attempts before it appears, so one bad day does not put it top.

### A dashboard worth opening

The panel's home screen now answers three questions at a glance.

- **The numbers.** Students and how many are active, lesson completions,
  published courses and lessons, certificates issued with the average score.
- **Progress by partner company.** A bar per partner showing how much of the
  published material their students have worked through. A partner with no
  students shows as zero rather than disappearing.
- **Students who have gone quiet.** Anyone who started a course, completed
  nothing for two weeks, and has no certificate — the one list on the page
  worth acting on. Finishing late still counts as finished, so nobody who
  earned a certificate appears here.

Every figure counts **learners only**: admins and creators never appear, not
their lesson completions and not the certificates they pick up while previewing
a final quiz.

**Courses** and **Lessons** now carry a number in the sidebar when something is
still in draft — hover it for an explanation. Creators only ever see a count of
their own products' work.

Press **Ctrl+K** (or **⌘K**) anywhere in the panel to search courses, lessons
and people. Results show the status, course or partner alongside the name, so
two people called the same thing are still telling apart. The sidebar can also
be collapsed now, and tables use the full width of the window.

### Product owners can write their own training — the Creator role

Product managers and module owners can now maintain the training for their own
product without being given the run of the platform. There are three roles:

- **Admin** — everything, exactly as before.
- **Creator** — courses and lessons for their assigned products only.
- **Learner** — takes courses on the student site; no panel access.

A new **Products** section lists the products/modules your training is about
(GARM, PTM, …). Assign a course to a product, then give someone the **Creator**
role in **Users** and tick the products they own. When they sign in they see
**Courses**, **Lessons** and **Media items** holding only their own products'
content — they can build and publish it just as you would.

Creators cannot see or edit another product's content (the rows are not in
their list, and a direct link does not work either), cannot open **Users**,
**Companies**, **Products** or **Certificates**, and cannot see student numbers
or the certificate report on the dashboard. Reports and the partner "Certified"
counts still measure **learners only**, so nobody is counted as a student just
because they have an account.

**Users** now opens on tabs — **All users**, **Admins**, **Creators**,
**Learners** — each with a count, so staff and students are no longer mixed
together in one list. There are **Role** and **Products** columns and filters
to match.

Reports count **learners only**, everywhere. Two places used to include staff
and no longer do: the dashboard's **Lesson completions** total (admins and
creators complete lessons while checking a course) and **Certificates issued by
course** (previewing a final quiz issues the admin a real certificate). Neither
counts towards student numbers now.

Nothing changed for your existing accounts: everyone who was an admin is still
an admin, everyone else is a learner. Existing courses have no product yet, so
they stay admin-only until you set one — that is the switch that hands a course
to its product owner.

### Courses are published on purpose, not by accident

Creating a course no longer puts it in front of students. Every new course
starts as a **Draft** that only admins can see, so you can build it — lessons,
quizzes and all — in peace, and open it to students when you are ready.

- **Courses** and **Lessons** now both have a **Status** column: **Draft**,
  **Published** or **Archived**, with **Publish** / **Unpublish** on each row.
- The **course** is the gate. New lessons stay **Published** as before, since
  nobody can see them until their course is published — so there is no extra
  step when you build a course. Use a lesson's **Unpublish** when you want to
  hold just that one back from a live course.
- Ready to go live? Click **Publish** on the course's row. A course needs at
  least one published lesson first, so students never open an empty course.
- Need it offline again? Click **Unpublish** — it returns to Draft and vanishes
  from the student site. **Nothing is deleted**: lessons, questions, student
  progress and issued certificates all stay exactly as they were.
- Retiring something for good? Open **Edit** and set **Status** to **Archived**.
  Also hidden from students, with its content and certificates kept.
- Drafts and archived items are hidden everywhere students could reach them —
  the course list, the lesson list inside a course, search engines' sitemap,
  quizzes and direct links — not just on the home page. As an admin you can
  still open a draft on the public site to preview it; a yellow bar reminds you
  students cannot see it.

Nothing changed for your existing courses and lessons: everything students could
see before this update is still **Published**.

## July 2026

### Certificate check no longer shows a score

The public verification page now shows only what matters to whoever is
checking: who it was issued to, the course, the date, and whether it is
**Valid** or **Revoked**. Passing is pass/fail, so the percentage is gone.
The score is still kept and visible to you in **Certificates**.

### Admins can preview the final quiz

Admins can now open and take any course's final quiz without finishing the
lessons first — useful for checking questions and the certificate. It issues a
real certificate to the admin account (revoke it afterwards under **Certificates**
if it was only a test). Students still have to finish every lesson.

### Final quiz link inside lessons

Students can now open the final quiz straight from the **Lessons** panel while
inside a lesson — no need to go back to the course page. If some lessons are
still unfinished, it shows how many are left. On the last lesson, the button
becomes **Take the final quiz**.

### Admin guide in the panel

A step-by-step guide for managers is now available in the panel under
**Guide** — how to build a course, run the final quiz, and issue certificates.

### Manage the final quiz and certificates in the panel

- A new **Certificates** section lists every issued certificate, with
  **Download**, **Resend email**, **Regenerate PDF**, **Revoke**, and **Export CSV**.
- Each course has a **Final quiz & certificate** settings block and a
  **Final questions** tab to build the question bank.
- The **Companies** list shows a **Certified** column (how many members passed).
- The dashboard shows **Certificates issued by course**.

### Cleaner certificate

Removed the score line from the printed certificate. The score is still kept
and shown on the verification page, in the student's account, and in the admin.

### Final quiz and certificates launched

After finishing every lesson in a course, students take a course-wide **final
quiz**. Passing (80% by default) automatically issues a **PDF certificate**
with the student's name, the course, the date, a unique number, and a QR code.
Certificates are emailed, available in the student's account, and can be
checked by anyone on a public verification page.
