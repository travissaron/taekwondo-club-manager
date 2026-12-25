# Judo Club Manager (Whitelabel) — User Guide

Welcome to **Judo Club Manager**. This guide covers everything Judoka (students), Senseis (instructors), and Club Administrators need to use and customise the portal.

---

## 1. Getting Started & Signing In

### First-Time Club Setup (`/portal/setup`)
When the portal is launched with an empty database, visiting `/portal/setup` creates the first **Head Sensei / Administrator** account.

### Accepting an Invitation (New Members)
1. Your Sensei will send you a unique 14-day invitation link (`/portal/invite/<token>`).
2. Open the link, choose a password (minimum 8 characters), and confirm it to activate your account.
3. Once activated, you will be signed in and taken to your **Syllabus Dashboard**.

### Signing In (`/portal/login`)
- Sign in with your email address and password.
- **Event Guest Accounts (`/portal/register-event`)**: Visitors can create a lightweight account solely to register for tournaments, seminars, and open-mat events.
- **Store Accounts (`/portal/store/register`)**: Visitors can create a Store-only account to purchase uniforms, belts, patches, and memberships without full syllabus access.

---

## 2. For Judoka (Students & Competitors)

### Syllabus Dashboard (`/portal/`)
Your home screen shows:
- **Your Profile Avatar & Belt Ring**: Your photo (or default user icon) is framed in your current belt colour. A **gold outer ring (`★`)** indicates your current grade was earned on the **Advanced Track**.
- **Progress Bars**:
  - **Current Grade**: Requirements completed for the rank you currently hold.
  - **Target Next Grade**: Requirements completed for your next belt.
  - **Overall to Shodan (1st Dan)**: Cumulative progress across the full syllabus.
- **Next Grading Readiness**: Tracks your time-in-grade (months) and mat hours/sessions since your last grade.
- **Grade Cards**: Click any belt (from *Foundations / Rokkyu* through *1st Dan / Shodan*) to open its interactive checklist.

### Grade Checklists (`/portal/grade/<slug>`)
- Tick off techniques as you learn and practice them on the mat (**Self-checked**).
- Items verified by an instructor display a **Sensei Verified** badge stamped with their Hanko seal and any assessor feedback.
- Items marked **Requires Work / Failed** highlight what to focus on before your next assessment.
- Click video links beside techniques to jump straight to demonstrations.

### Technical Curriculum Bar
The secondary navigation bar gives you direct access to the complete Kodokan & club reference library:
- **Fundamentals (`/portal/fundamentals`)**: Etiquette (*Reiho*), *Ukemi* (breakfalls), posture, gripping, and *Happo no Kuzushi*.
- **Gokyo (40) (`/portal/gokyo`)**: All 40 traditional Kodokan throws organized by set (*Dai-Ikkyo* through *Dai-Gokyo*) with clickable video timestamps.
- **Katame-Waza (`/portal/katame`)**: *Osaekomi-waza* (hold-downs), *Shime-waza* (strangles/chokes), and *Kansetsu-waza* (armlocks).
- **Ne-Waza (`/portal/newaza`)**: Escapes, turnovers, guard passes, and throw-to-mat transitions (*Renraku*).
- **Shimmeisho-no-Waza (`/portal/shimmeisho`)** & **Additional Waza (`/portal/additional-waza`)**: Extended Kodokan 67/100 throws and *Atemi-waza* / *Kappō* reference.
- **Kata (`/portal/kata`)**: *Kodomo-no-Kata*, *Nage-no-Kata* (all 5 sets), *Katame-no-Kata*, and formal kata references.
- **Historical Forms (`/portal/historical`)**: Classical lineage forms (*Itsutsu-no-Kata*, *Koshiki-no-Kata*, *Ju-no-Kata*, etc.).
- **Adaptive (`/portal/adaptive`)**: Site-wide accessibility controls (also available anytime via **♿ A11y** in the top bar), extended tactile descriptions for visually impaired judoka, full video subtitle cues, and bilingual Braille companion downloads.
- **Refereeing & Coaching (`/portal/officiating`)**: IJF/national rules, referee signals, and coaching accreditation links.
- **Terminology (`/portal/terminology`)**: Japanese vocabulary, scoring terms, and dojo commands.
- **Documents (`/portal/documents`)**: Downloadable PDFs including the Club Grading Syllabus, Code of Conduct, Kodokan Definitions, and governing body policies.

### Training & Competition Logs (`Training ▾` Menu)
- **Fight Record (`/portal/fights`)**: Log tournament bouts (*Shiai*) using modern or classical scoring (*Ippon*, *Waza-ari*, *Yuko*, *Koka*, *Shido*, *Chui*, *Keikoku*, *Hantei*) and automatically calculate Contest Pathway points.
- **Training Log (`/portal/training`)**: Log mat sessions, *Randori*, *Kata* practice, and Strength & Conditioning sessions, plus body-weight / performance metrics.
- **Focus Techniques (`/portal/working-on`)**: Maintain a personal shortlist of throws, pins, or counters you are actively drilling.
- **Reflective Journal (`/portal/journal`)**: Private training reflections and mat notes.
- **Gallery (`/portal/gallery`)**: Club and personal training photos.
- **Injuries (`/portal/injuries`)**: Track injuries, recovery notes, and return-to-mat clearance.
- **Session Plans (`/portal/session-plans`)** & **Periodic Reviews (`/portal/reviews`)**: View structured training plans and periodic progress reviews.

### Dojo Services (`Dojo ▾` Menu)
- **Calendar (`/portal/calendar`)**: Weekly dojo class timetable.
- **Events (`/portal/events`)**: View and register for upcoming gradings, seminars, and tournaments.
- **Dojo Store (`/portal/store`)**: Order uniforms, belts, patches, books, and training memberships (with optional Dolibarr/Stripe invoicing).
- **Dojo Kiosk (`/portal/kiosk`)**: Tablet self sign-in station at the dojo entrance.
- **Grading Slip (`/portal/certificate`)**: View and print your official PDF/printable grading assessment slip with QR verification code and Sensei/Dojo Hanko seals.

### Profile & Martial Arts Passport (`/portal/profile`)
- Upload a **Profile Photo** (framed in your belt colour ring).
- Set your **Date of Birth** (automatically calculates Cadet/Junior/Senior/Veterans & Masters divisions and Birthday Throws milestones), **Emergency Contact**, **Medical Notes**, **Target Weight Class**, and **Multi-Discipline Ranks** (e.g., BJJ, Sambo, Kosen Judo).
- **Export / Import Passport JSON (`/portal/export/profile.json`)**: Download a portable `xten.martial-arts.passport.v1` file of your ranks, syllabus progress, fights, and training logs.

---

## 3. For Senseis & Coaches (Instructors)

### Sensei Seal & Signature (`/portal/profile`)
Before certifying grades, upload your personal **Mitome-in (Hanko seal)** and **Signature** image (PNG, JPG, or WEBP, max 2 MB) on your Profile page. You can also set your **Rank Credentials** (e.g., *3rd Dan · Coach*) and optional **Personal Kiosk PIN**.

### Sensei Portal (`/portal/admin`)
- **Dojo Roster**: View every member's current belt, active/pending invite status (`⏳ Invite Pending` vs `✓ Active`), current-grade vs. Shodan completion, grading readiness, pathway points, and WWCC expiry alerts.
- **1-Click Class Roll-Call**: Expand the roll-call panel, tick all members present on the mat, and credit verified training hours to everyone's Training Log in one click.
- **Global Dojo Kiosk PIN**: Set or update the shared PIN (default `1882`) used to lock/unlock the entrance tablet kiosk.
- **Kiosk Session Feedback**: Review post-session ratings and contact requests submitted by students on the kiosk.
- **Invite New Member (`/portal/admin/invite`)**: Generate a 14-day invitation link for a student, coach, or Sensei.

### Evaluating & Grading a Member (`/portal/admin/student/<id>`)
Click any member's name in the Sensei Portal to:
- **Verify Individual Techniques**: Tick off requirements as **Sensei Verified** (stamped with your Hanko) or mark items needing work with feedback notes, or bulk-verify an entire grade.
- **Record Official Grading Assessment**:
  - Choose the **Grade Assessed** (defaults to `-- Blank --` so senior Dan ranks are not mislabelled), optional **Junior Mon / Stripe**, **Outcome** (*Passed*, *Standard Pass*, or *Failed / Resit Required*), **Advanced Track**, **Kata Performed**, **Date**, and **Detailed Feedback**.
  - Passed assessments automatically promote the member's belt rank and generate a verifiable certificate code using your club's configured prefix (e.g., `JCM-5TH-...`).
- **View/Print Certificate Slip**: Open or print the member's official assessment slip or verify any code publicly at `/portal/verify`.

---

## 4. For Club Administrators (Branding, Backups & Updates)

### Club Settings & Branding (`/portal/admin/settings`)
Click **⚙️ Club Settings & Updates** in the Sensei Portal to customise your club's instance without editing code:
- **Club Identity**: Club name, Japanese kanji mark, header wordmark & badge, browser title, default dojo location, certificate ID prefix, contact email, and primary accent colour.
- **Seals & Media**: Upload your **Dojo Kaku-in Seal**, **Default Sensei Seal**, **Club Emblem / Favicon**, and **Landing Page Hero Image** (or reset any of them to the built-in generic placeholders).
- **Customisable Copy**: Edit the public landing page headline, introduction, examination standards card, certificate affiliation subtitle, and footer legal line.

### Backups & Updates (`/portal/admin/settings` or `./update.sh`)
- **Download SQLite Backup**: Click **⬇ Download SQLite Backup** in `/portal/admin/settings` to download a consistent snapshot of `portal/data/judo.sqlite`.
- **Apply `.zip` Update**: Upload a release `.zip` archive in `/portal/admin/settings`. The portal automatically creates a pre-update backup in `backups/`, updates application files while preserving `portal/data/`, `.env`, uploads, and videos, and runs database migrations automatically.
- **CLI / Git Update**: Run `./update.sh` (or `./update.sh path/to/release.zip`) from the repository root.

---

## 5. Dojo Entrance Tablet Kiosk (`/portal/kiosk`)

1. Open `/portal/kiosk` on a tablet at the dojo door and enter the **Global Dojo Kiosk PIN** to lock the tablet into Kiosk Mode (navigation is hidden so students cannot access other accounts).
2. Arriving judoka tap their name to sign in to the mat session—this automatically logs their attendance in their Training Log.
3. Optional post-session feedback lets students rate the class or request a chat with a Sensei.
4. To exit Kiosk Mode, tap **Unlock** and enter the Global Kiosk PIN (or a Sensei's personal Kiosk PIN to jump straight into their account).

---

## 6. Public Certificate Verification (`/portal/verify`)

Anyone (parents, tournament officials, or national/state governing bodies) can visit `/portal/verify`—or scan the QR code on any printed Grading Slip—to confirm a certificate code or member Passport ID against the live registry.
