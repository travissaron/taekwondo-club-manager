<?php
/**
 * Judo Tora Ryu (柔道 虎流) — Extended Technical Curriculum Data
 * Covers:
 *  - Ne-Waza (Passing Guard & Roll Overs / Turnovers)
 *  - Shimmeisho-no-Waza (UWA Judo, Kodokan 67 less Gokyo, Kodokan 100 less Gokyo)
 *  - Additional Waza (Renraku-Waza & Kaeshi-Waza mapped across all 40 Gokyo)
 *  - Historical Forms (Tenjin Shin'yō-ryū & Tenshin Shōden Katori Shintō-ryū)
 *  - Official Refereeing & Coaching Resources
 *  - Flat technique list for Fight Record winning-technique autocomplete
 */
declare(strict_types=1);

/** Ne-Waza: Guard Passing & Roll Overs / Turnovers (Common/Standard Judo Japanese) */
function newaza_curriculum(): array {
    return [
        'guard_passing' => [
            'title' => 'Passing the Guard (Moving Past the Legs)',
            'japanese' => '足抜き · ガードパス',
            'romaji' => 'Ashi-Nuki / Dō-Jime-Nuki / Gādo Pasu',
            'note' => 'The Kodokan does not assign formal canonical names to guard passes (unlike Osaekomi/Shime/Kansetsu). Standard dojo Japanese uses Ashi-nuki (足抜き, extracting past the legs), Dō-osae-nuki (胴押さえ抜き), or loanword Gādo Pasu (ガードパス). Additional club passes can be added to this array anytime.',
            'items' => [
                [
                    'romaji' => 'Katsugi-Nuki (Katsugi Pasu)',
                    'kanji' => '担ぎ抜き (担ぎパス)',
                    'english' => 'Over-Under / Shoulder-Hoist Pass',
                    'desc' => 'Thread one arm under Uke\'s leg onto the shoulder (katsugi), control the opposite hip/lapel, drive shoulder pressure across the abdomen and step past to Yoko-shiho-gatame.',
                ],
                [
                    'romaji' => 'Ryō-Ashi Katsugi-Nuki',
                    'kanji' => '両足担ぎ抜き',
                    'english' => 'Double-Under (Stack) Pass',
                    'desc' => 'Scoop underneath both legs, stack Uke\'s hips upward toward their shoulders, walk to one side and settle into Kami-shiho-gatame or Yoko-shiho-gatame.',
                ],
                [
                    'romaji' => 'Matagi-Nuki',
                    'kanji' => '跨ぎ抜き',
                    'english' => 'Step-Over / Knee-Cut Pass (Knee Slice)',
                    'desc' => 'Pin Uke\'s inside thigh or knee, slide your shin diagonally across the thigh while controlling the far sleeve/collar, and clear the bottom leg into Kesa-gatame or Tate-shiho-gatame.',
                ],
                [
                    'romaji' => 'Hiza-Osae-Nuki (Toreando Pasu)',
                    'kanji' => '膝押さえ抜き (トレアンドパス)',
                    'english' => 'Torreando / Bullfighter Knee-Pin Pass',
                    'desc' => 'Grip both trousers at the knees, pin or redirect Uke\'s legs sharply to one side while circling swiftly to the opposite flank.',
                ],
                [
                    'romaji' => 'Ashi-Kiri-Nuki (Mawari-Komi)',
                    'kanji' => '足切り抜き (回り込み)',
                    'english' => 'Leg-Drag / Side-Circle Pass',
                    'desc' => 'Pull Uke\'s lead foot across your centerline to collapse the hip angle, staple the thigh with your knee, and advance to the side.',
                ],
                [
                    'romaji' => 'Nijū-Garami-Nuki (Hāfu Gādo Nuki)',
                    'kanji' => '二重絡み抜き (ハーフガード抜き)',
                    'english' => 'Half-Guard Extraction Pass',
                    'desc' => 'Flatten Uke\'s shoulders with cross-face (makura/collar) and underhook control, pry the trapped knee free using the free foot, and establish Tate-shiho-gatame.',
                ],
                [
                    'romaji' => 'Tachi-Agari Dō-Nuki',
                    'kanji' => '立ち上がり胴抜き',
                    'english' => 'Standing Closed-Guard Break & Pass',
                    'desc' => 'Control sleeve/lapel, posture upright onto both feet to break the closed guard lock cleanly without exposing a triangle or armbar, then drop into a knee-cut or torreando pass.',
                ],
            ],
        ],
        'roll_overs' => [
            'title' => 'Roll Overs & Turnovers (Attacking Turtle & Prone)',
            'japanese' => '亀取り · 返し · 転がし',
            'romaji' => 'Kame-Tori / Hikkuri-Kaeshi / Korogashi',
            'note' => 'Common Japanese judo terminology for turning over a defensive opponent in turtle (Kame · 亀) or prone/flat (Utsubuse · うつ伏せ) positions into Osaekomi-waza, Shime-waza, or Kansetsu-waza.',
            'items' => [
                [
                    'romaji' => 'Obi-Tori-Gaeshi (Ne-Waza)',
                    'kanji' => '帯取返し (寝技)',
                    'english' => 'Belt-Grip Rollover (from Turtle)',
                    'desc' => 'Reach over Uke\'s back to grip the belt (or far trouser), drive your head/shoulder into the side, and roll Uke cleanly onto their back into Yoko-shiho-gatame.',
                ],
                [
                    'romaji' => 'Eri-Dori-Gaeshi (Hikkuri-Kaeshi)',
                    'kanji' => '襟取り返し (ひっくり返し)',
                    'english' => 'Cross-Collar & Ankle / Far-Knee Turnover',
                    'desc' => 'Feed a deep lapel grip with one hand while hooking the far ankle or thigh with the other; drive chest weight forward diagonally to tip Uke onto their shoulders.',
                ],
                [
                    'romaji' => 'Tawara-Gaeshi (Kame-Tori)',
                    'kanji' => '俵返し (亀取り)',
                    'english' => 'Rice-Bag Rollover (Front Turtle Flip)',
                    'desc' => 'Lock arms around Uke\'s waist from directly in front of the turtle, pull hips tight, and roll straight back over your shoulder to land in Tate-shiho-gatame.',
                ],
                [
                    'romaji' => 'Ude-Tori-Gaeshi (Half-Nelson / Arm-Trap Roll)',
                    'kanji' => '腕取り返し',
                    'english' => 'Far-Arm / Half-Nelson Breakdown & Roll',
                    'desc' => 'Break down the near elbow base, thread underneath the far armpit or wrist, and lever Uke sideways directly into Kuzure-kesa-gatame or Kata-gatame.',
                ],
                [
                    'romaji' => 'Sankaku-Gaeshi (Yoko-Sankaku-Tori)',
                    'kanji' => '三角返し (横三角取り)',
                    'english' => 'Triangle Turnover from Turtle',
                    'desc' => 'Insert shin between Uke\'s arm and thigh from the side/front of turtle, trap the head and arm with legs, roll Uke over into Yoko-sankaku-gatame or Sankaku-jime.',
                ],
                [
                    'romaji' => 'Hiza-Iri-Gaeshi (Kansetsu / Rolling Juji Entry)',
                    'kanji' => '膝入れ返し (横転固め入り)',
                    'english' => 'Knee-Wedge Rollover / Ōten-Gatame Entry',
                    'desc' => 'Wedge the knee behind Uke\'s elbow or thigh while gripping the far collar/belt and rolling forward over your shoulder into Juji-gatame (Ōten-gatame) or Kami-shiho-gatame.',
                ],
                [
                    'romaji' => 'Koshi-Jime / Clock-Choke Turnover',
                    'kanji' => '腰絞め返し',
                    'english' => 'Lapel Clock-Choke Rollover',
                    'desc' => 'Thread a deep cross-collar grip across Uke\'s neck, pin the far hip with your chest, and circle head-side ("walking the clock") to finish the strangle or force a rollover.',
                ],
                [
                    'romaji' => 'Utsubuse-Gaeshi (Ashikubi / Mata-Dori)',
                    'kanji' => 'うつ伏せ返し (足首・股取り)',
                    'english' => 'Prone (Flat-Belly) Leg-Trap Rollover',
                    'desc' => 'Against a completely flat opponent, thread between the thighs or hook the ankle while lifting the opposite collar/belt to pry one hip off the mat and turn them over.',
                ],
            ],
        ],
        'guard_and_sweeps' => [
            'title' => 'Guard & Sweeps (Guard Pulling, Control & Reversals)',
            'japanese' => '引き込み・胴押さえ・返し技',
            'romaji' => 'Hiki-Komi / Dō-Osae / Gaeshi-Waza',
            'note' => 'Traditional and modern judo guard positions, guard entries, and sweeps. Presented with acknowledgement to Chadi (YouTube reference: https://www.youtube.com/watch?v=6WxKDSbHaDA). Note: Daki-age (guard slam) is listed for historical/awareness completeness and is prohibited in competition.',
            'video_url' => 'https://www.youtube.com/watch?v=6WxKDSbHaDA',
            'video_credit' => 'Chadi — Judo Guard & Traditional Terminology (YouTube)',
            'items' => [
                [
                    'romaji' => 'Hiki-Komi',
                    'kanji' => '引き込み',
                    'english' => 'Guard Pulling',
                    'desc' => 'Drawing Uke down into your guard from standing or kneeling engagement using lapel and sleeve grips (note modern IJF rules require an immediate legitimate ne-waza attack/transition to avoid matte or shido).',
                ],
                [
                    'romaji' => 'Daki-Age',
                    'kanji' => '抱上',
                    'english' => 'Guard Slamming / Lifting Body Slam (Prohibited in Shiai)',
                    'desc' => 'Lifting an opponent off the tatami from inside their closed guard and driving them back down. Historically recorded in Kodokan Judo (and formerly scored Ippon as a throw if lifted to shoulder height), now banned (Kinshi-waza) in modern competition for neck and spinal safety.',
                ],
                [
                    'romaji' => 'Dō-Osae',
                    'kanji' => '胴押さえ',
                    'english' => 'Closed Guard',
                    'desc' => 'Wrapping both legs securely around Uke\'s waist with ankles crossed behind their back to control posture, break balance, and set up sweeps, strangles, or armlocks.',
                ],
                [
                    'romaji' => 'Ashi-Kannuki',
                    'kanji' => '足閂',
                    'english' => 'Half Guard',
                    'desc' => 'Entangling and clamping one of Uke\'s legs between both of your legs while controlling their upper body or hip to prevent a pass and launch underhook sweeps or back takes.',
                ],
                [
                    'romaji' => 'Hikikomi-Gaeshi',
                    'kanji' => '引込返',
                    'english' => 'Butterfly Sweep (Pulling-In Reversal)',
                    'desc' => 'Inserting one or both hooks (insteps) inside Uke\'s thighs while seated, securing an overhook/underhook or belt/collar grip, and falling back/sideways to elevate and sweep Uke over.',
                ],
                [
                    'romaji' => 'Udehishigi-Hiza-Gatame-Gaeshi',
                    'kanji' => '腕挫膝固返',
                    'english' => 'Lasso Sweep',
                    'desc' => 'Threading one leg over and under Uke\'s gripped sleeve/arm to trap the shoulder and elbow (lasso hook), off-balancing Uke laterally and sweeping them directly onto their back.',
                ],
                [
                    'romaji' => 'Ashi-Kikasete-Kaesu',
                    'kanji' => '足利かせて返す',
                    'english' => 'De La Riva Sweep',
                    'desc' => 'Hooking one leg from the outside around behind Uke\'s lead thigh/hip while gripping the ankle and far sleeve/collar to collapse Uke\'s base backward or laterally into a sweep.',
                ],
            ],
        ],
        'kinshi_waza' => [
            'title' => 'Ne-Waza Kinshi-Waza (Prohibited & Historical Groundwork)',
            'japanese' => '禁止技（寝技・歴史的技術）',
            'romaji' => 'Kinshi-Waza (Ne-Waza)',
            'note' => 'IMPORTANT — Banned Status & Historical Nature: The techniques below are strictly PROHIBITED (Hansoku-make / Kinshi-waza) in Kodokan randori and IJF/JA competition due to severe risk of neck, spine, or knee injury. They are documented solely for historical context, Kata understanding (e.g. Ashi-garami in Katame-no-Kata), and referee/safety awareness. Do NOT apply these in live randori.',
            'items' => [
                [
                    'romaji' => 'Dō-Jime',
                    'kanji' => '胴絞',
                    'english' => 'Trunk / Body Scissor Squeeze (Kinshi-waza)',
                    'desc' => 'Crossing the ankles around Uke\'s torso/ribs from guard or back control and squeezing forcefully with the legs. Prohibited in competition and randori due to rib and internal compression injury risk.',
                ],
                [
                    'romaji' => 'Ashi-Garami',
                    'kanji' => '足緘',
                    'english' => 'Leg Entanglement (Kinshi-waza · Katame-no-Kata Form 15)',
                    'desc' => 'Entangling Uke\'s leg from underneath while twisting the knee joint. Prohibited in randori and shiai; preserved strictly in formal demonstration as the final technique of Katame-no-Kata.',
                ],
                [
                    'romaji' => 'Daki-Age',
                    'kanji' => '抱上',
                    'english' => 'High Guard Lift & Slam (Kinshi-waza)',
                    'desc' => 'Lifting Uke high out of closed guard and slamming them onto the tatami. Historically used as a guard-breaking counter before being banned to prevent cervical spine and head trauma.',
                ],
                [
                    'romaji' => 'Kubi-Hishigi / Kubi-Kansetsu',
                    'kanji' => '首挫・首関節',
                    'english' => 'Neck Crank / Cervical Spine Lock (Kinshi-waza)',
                    'desc' => 'Any twisting, bending, or cranking force applied directly to Uke\'s neck or spine without a true vascular/tracheal strangle. Strictly banned across all Kodokan and IJF Judo.',
                ],
                [
                    'romaji' => 'Ashi-Kansetsu-Waza (Hiza / Ashikubi)',
                    'kanji' => '足関節技',
                    'english' => 'Leg, Knee & Ankle Joint Locks (Kinshi-waza)',
                    'desc' => 'Joint locks targeting any joint other than the elbow (e.g. knee bars, heel hooks, toe holds). Under Kodokan rules, legal Kansetsu-waza applies strictly to the elbow joint (Hiji) only.',
                ],
            ],
        ],
    ];
}

/** Shimmeisho-no-Waza (UWA Judo), Kodokan 67 (less Gokyo), and Kodokan 100 (less Gokyo) */
function shimmeisho_and_kodokan_library(): array {
    return [
        'uwa_shimmeisho' => [
            'title' => 'UWA Judo Syllabus — Shimmeisho-no-Waza (Recognised Additional Throws)',
            'japanese' => '新名称の技 (UWA 柔道シラバス)',
            'desc' => 'Taken directly from the UWA Judo Club Senior Kyu & Dan Grading Syllabus (pages 12–13): 19 Kodokan-recognised Shimmeisho-no-Waza plus 8 additional non-formally-recognised / specialist throws.',
            'groups' => [
                'Te-Waza (手技 · Hand Techniques)' => [
                    ['name' => 'Morote Gari', 'kanji' => '双手刈', 'en' => 'Two-Hand Reap', 'note' => 'IJF leg-grab restricted in modern shiai; valid Kodokan technique', 'vid_time' => '0:19:30'],
                    ['name' => 'Kuchiki Taoshi', 'kanji' => '朽木倒', 'en' => 'One-Hand Drop (Dead Tree Drop)', 'note' => 'IJF leg-grab restricted in modern shiai; valid Kodokan technique', 'vid_time' => '0:21:13'],
                    ['name' => 'Kibisu Gaeshi', 'kanji' => '踵返', 'en' => 'Heel Trip / Reversal', 'note' => 'IJF leg-grab restricted in modern shiai; valid Kodokan technique', 'vid_time' => '0:24:00'],
                    ['name' => 'Uchi Mata Sukashi', 'kanji' => '内股すかし', 'en' => 'Inner Thigh Throw Slip', 'note' => 'Timing slip counter against Uchi-mata', 'vid_time' => '0:28:12'],
                    ['name' => 'Ippon Seoi Nage', 'kanji' => '一本背負投', 'en' => 'One-Arm Shoulder Throw', 'note' => 'Distinguished from Morote Seoi-nage', 'vid_time' => '0:04:10'],
                ],
                'Koshi-Waza (腰技 · Hip Techniques)' => [
                    ['name' => 'Sode Tsurikomi Goshi', 'kanji' => '袖釣込腰', 'en' => 'Sleeve Lifting Pulling Hip Throw', 'note' => 'Dual-sleeve hip throw', 'vid_time' => '0:37:09'],
                    ['name' => 'Daki Age', 'kanji' => '抱上', 'en' => 'High Lift', 'note' => 'Not used in shiai or randori (safety); retired from 2017 Kodokan 100 list', 'vid_time' => '0:46:46'],
                ],
                'Ashi-Waza (足技 · Foot / Leg Techniques)' => [
                    ['name' => 'Tsubame Gaeshi', 'kanji' => '燕返', 'en' => 'Swallow Counter (against De-ashi-harai)', 'note' => 'Counter foot sweep', 'vid_time' => '0:56:39'],
                    ['name' => 'Ko Uchi Gaeshi', 'kanji' => '小内返', 'en' => 'Minor Inner Reaping Counter', 'note' => 'Classified under Te-waza in Kodokan 67/100', 'vid_time' => '0:26:42'],
                    ['name' => 'O Uchi Gaeshi', 'kanji' => '大内返', 'en' => 'Major Inner Reaping Counter', 'note' => 'Counter to O-uchi-gari', 'vid_time' => '1:14:53'],
                    ['name' => 'O Soto Gaeshi', 'kanji' => '大外返', 'en' => 'Major Outer Reaping Counter', 'note' => 'Counter to O-soto-gari', 'vid_time' => '1:05:55'],
                    ['name' => 'Harai Goshi Gaeshi', 'kanji' => '払腰返', 'en' => 'Sweeping Hip Counter', 'note' => 'Counter to Harai-goshi', 'vid_time' => '1:20:55'],
                    ['name' => 'Hane Goshi Gaeshi', 'kanji' => '跳腰返', 'en' => 'Spring Hip Counter', 'note' => 'Counter to Hane-goshi', 'vid_time' => '1:19:44'],
                    ['name' => 'Uchi Mata Gaeshi', 'kanji' => '内股返', 'en' => 'Inner Thigh Counter', 'note' => 'Counter to Uchi-mata', 'vid_time' => '1:12:28'],
                    ['name' => 'Kawazu Gake', 'kanji' => '河津掛', 'en' => 'One-Leg Entanglement', 'note' => 'Kinshi-waza (禁止技 · Forbidden in shiai/randori)', 'vid_time' => '1:50:10'],
                ],
                'Yoko-Sutemi-Waza (横捨身技 · Side Sacrifice Techniques)' => [
                    ['name' => 'O Soto Makikomi', 'kanji' => '大外巻込', 'en' => 'Major Outer Winding', 'note' => 'Winding variation of O-soto-gari', 'vid_time' => '1:47:34'],
                    ['name' => 'Uchi Mata Makikomi', 'kanji' => '内股巻込', 'en' => 'Inner Thigh Winding', 'note' => 'Winding variation of Uchi-mata', 'vid_time' => '1:46:08'],
                    ['name' => 'Harai Makikomi', 'kanji' => '払巻込', 'en' => 'Sweeping Hip Winding', 'note' => 'Winding variation of Harai-goshi', 'vid_time' => '1:44:28'],
                    ['name' => 'Kani Basami', 'kanji' => '蟹挟', 'en' => 'Flying Scissors Throw', 'note' => 'Kinshi-waza (禁止技 · Forbidden in shiai/randori)', 'vid_time' => '1:40:09'],
                ],
                'UWA Additional Throws (Habukareta-Waza & Specialist Variants)' => [
                    ['name' => 'Seoi Otoshi', 'kanji' => '背負落', 'en' => 'Shoulder Drop', 'note' => '1895 Habukareta-waza · Included in Kodokan 67 & 100', 'vid_time' => '0:06:08'],
                    ['name' => 'Obi Otoshi', 'kanji' => '帯落', 'en' => 'Belt Drop', 'note' => '1895 Habukareta-waza · Included in Kodokan 67 & 100', 'vid_time' => '0:18:33'],
                    ['name' => 'Yama Arashi', 'kanji' => '山嵐', 'en' => 'Mountain Storm', 'note' => '1895 Habukareta-waza · Included in Kodokan 67 & 100', 'vid_time' => '0:29:57'],
                    ['name' => 'O Soto Otoshi', 'kanji' => '大外落', 'en' => 'Major Outer Drop', 'note' => '1895 Habukareta-waza · Included in Kodokan 67 & 100', 'vid_time' => '1:03:24'],
                    ['name' => 'Ken-Ken Uchi Mata', 'kanji' => 'けんけん内股', 'en' => 'Hopping Inner Thigh Throw', 'note' => 'Common shiai variant (not a separate Kodokan 67/100 name)', 'vid_time' => ''],
                    ['name' => 'Hikikomi Gaeshi', 'kanji' => '引込返', 'en' => 'Pulling-In Reversal (over-top belt grip)', 'note' => '1895 Habukareta-waza · Included in Kodokan 67 & 100', 'vid_time' => '1:27:28'],
                    ['name' => 'Tawara Gaeshi', 'kanji' => '俵返', 'en' => 'Rice Bag Reversal', 'note' => '1895 Habukareta-waza · Included in Kodokan 67 & 100', 'vid_time' => '1:28:49'],
                    ['name' => 'Uchi Makikomi', 'kanji' => '内巻込', 'en' => 'Inner Winding Throw', 'note' => '1895 Habukareta-waza · Included in Kodokan 67 & 100', 'vid_time' => '1:41:38'],
                ],
            ],
        ],

        'kodokan_67_less_gokyo' => [
            'title' => 'Kodokan 67 Nage-Waza — Less the 40 Gokyo (27 Throws)',
            'japanese' => '講道館投技67本（五教40本を除く27本）',
            'desc' => 'The 1982 / 1997 Kodokan 67 Throwing Techniques minus the 40 throws of the 1920 Gokyo-no-Waza leaves 27 throws: 8 Habukareta-Waza (省かれた技 · preserved from the 1895 Gokyo) and 19 Shinmeisho-no-Waza (新名称の技 · newly designated throws). All 27 appear in the official Kodokan 67 demonstration video (RTPxyhdy4qs).',
            'habukareta' => [
                ['name' => 'Seoi Otoshi', 'kanji' => '背負落', 'type' => 'Te-waza', 'en' => 'Shoulder Drop', 'vid_time' => '0:06:08'],
                ['name' => 'Obi Otoshi', 'kanji' => '帯落', 'type' => 'Te-waza', 'en' => 'Belt Drop', 'vid_time' => '0:18:33'],
                ['name' => 'Yama Arashi', 'kanji' => '山嵐', 'type' => 'Te-waza', 'en' => 'Mountain Storm', 'vid_time' => '0:29:57'],
                ['name' => 'O Soto Otoshi', 'kanji' => '大外落', 'type' => 'Ashi-waza', 'en' => 'Major Outer Drop', 'vid_time' => '1:03:24'],
                ['name' => 'Hikikomi Gaeshi', 'kanji' => '引込返', 'type' => 'Ma-sutemi-waza', 'en' => 'Pulling-In Reversal', 'vid_time' => '1:27:28'],
                ['name' => 'Tawara Gaeshi', 'kanji' => '俵返', 'type' => 'Ma-sutemi-waza', 'en' => 'Rice Bag Reversal', 'vid_time' => '1:28:49'],
                ['name' => 'Daki Wakare', 'kanji' => '抱分', 'type' => 'Yoko-sutemi-waza', 'en' => 'High Separation', 'vid_time' => '1:37:23'],
                ['name' => 'Uchi Makikomi', 'kanji' => '内巻込', 'type' => 'Yoko-sutemi-waza', 'en' => 'Inner Winding Throw', 'vid_time' => '1:41:38'],
            ],
            'shinmeisho_19' => [
                ['name' => 'Ippon Seoi Nage', 'kanji' => '一本背負投', 'type' => 'Te-waza', 'en' => 'One-Arm Shoulder Throw', 'vid_time' => '0:04:10'],
                ['name' => 'Morote Gari', 'kanji' => '双手刈', 'type' => 'Te-waza', 'en' => 'Two-Hand Reap', 'vid_time' => '0:19:30'],
                ['name' => 'Kuchiki Taoshi', 'kanji' => '朽木倒', 'type' => 'Te-waza', 'en' => 'Single-Leg / Dead Tree Drop', 'vid_time' => '0:21:13'],
                ['name' => 'Kibisu Gaeshi', 'kanji' => '踵返', 'type' => 'Te-waza', 'en' => 'Heel Trip Reversal', 'vid_time' => '0:24:00'],
                ['name' => 'Uchi Mata Sukashi', 'kanji' => '内股すかし', 'type' => 'Te-waza', 'en' => 'Inner Thigh Slip', 'vid_time' => '0:28:12'],
                ['name' => 'Ko Uchi Gaeshi', 'kanji' => '小内返', 'type' => 'Te-waza', 'en' => 'Minor Inner Reap Counter', 'vid_time' => '0:26:42'],
                ['name' => 'Sode Tsurikomi Goshi', 'kanji' => '袖釣込腰', 'type' => 'Koshi-waza', 'en' => 'Sleeve Lifting Pulling Hip', 'vid_time' => '0:37:09'],
                ['name' => 'Daki Age', 'kanji' => '抱上', 'type' => 'Koshi-waza', 'en' => 'High Lift (Retired 2017)', 'vid_time' => '0:46:46'],
                ['name' => 'Tsubame Gaeshi', 'kanji' => '燕返', 'type' => 'Ashi-waza', 'en' => 'Swallow Counter', 'vid_time' => '0:56:39'],
                ['name' => 'O Soto Gaeshi', 'kanji' => '大外返', 'type' => 'Ashi-waza', 'en' => 'Major Outer Reap Counter', 'vid_time' => '1:05:55'],
                ['name' => 'O Uchi Gaeshi', 'kanji' => '大内返', 'type' => 'Ashi-waza', 'en' => 'Major Inner Reap Counter', 'vid_time' => '1:14:53'],
                ['name' => 'Hane Goshi Gaeshi', 'kanji' => '跳腰返', 'type' => 'Ashi-waza', 'en' => 'Spring Hip Counter', 'vid_time' => '1:19:44'],
                ['name' => 'Harai Goshi Gaeshi', 'kanji' => '払腰返', 'type' => 'Ashi-waza', 'en' => 'Sweeping Hip Counter', 'vid_time' => '1:20:55'],
                ['name' => 'Uchi Mata Gaeshi', 'kanji' => '内股返', 'type' => 'Ashi-waza', 'en' => 'Inner Thigh Counter', 'vid_time' => '1:12:28'],
                ['name' => 'Kani Basami', 'kanji' => '蟹挟', 'type' => 'Yoko-sutemi-waza', 'en' => 'Scissors Throw (Kinshi-waza)', 'vid_time' => '1:40:09'],
                ['name' => 'Harai Makikomi', 'kanji' => '払巻込', 'type' => 'Yoko-sutemi-waza', 'en' => 'Sweeping Hip Winding', 'vid_time' => '1:44:28'],
                ['name' => 'Uchi Mata Makikomi', 'kanji' => '内股巻込', 'type' => 'Yoko-sutemi-waza', 'en' => 'Inner Thigh Winding', 'vid_time' => '1:46:08'],
                ['name' => 'O Soto Makikomi', 'kanji' => '大外巻込', 'type' => 'Yoko-sutemi-waza', 'en' => 'Major Outer Winding', 'vid_time' => '1:47:34'],
                ['name' => 'Kawazu Gake', 'kanji' => '河津掛', 'type' => 'Yoko-sutemi-waza', 'en' => 'One-Leg Entanglement (Kinshi-waza)', 'vid_time' => '1:50:10'],
            ],
        ],

        'kodokan_100_less_gokyo' => [
            'title' => 'Kodokan 100 Techniques (2017 Revision) — Less the 40 Gokyo (60 Techniques)',
            'japanese' => '柔道の技名称 100本（五教40本を除く60本：投技28本＋固技32本）',
            'desc' => 'Effective 1 April 2017 (per official Kodokan Names of Judo Techniques), the Kodokan 100 comprises 68 Nage-waza + 32 Katame-waza. Subtracting the 40 Gokyo throws leaves 28 non-Gokyo Nage-waza (adding Obi-tori-gaeshi and Ko-uchi-makikomi while retiring Daki-age) plus 32 official Katame-waza (including Uki-gatame and Ura-gatame).',
            'new_2017_additions' => [
                ['name' => 'Obi Tori Gaeshi', 'kanji' => '帯取返', 'type' => 'Te-waza (2017 Addition)', 'en' => 'Belt-Grip Reversal Throw'],
                ['name' => 'Ko Uchi Makikomi', 'kanji' => '小内巻込', 'type' => 'Yoko-sutemi-waza (2017 Addition)', 'en' => 'Minor Inner Winding Throw'],
                ['name' => 'Uki Gatame', 'kanji' => '浮固', 'type' => 'Osaekomi-waza (2017 Addition)', 'en' => 'Floating Hold'],
                ['name' => 'Ura Gatame', 'kanji' => '裏固', 'type' => 'Osaekomi-waza (2017 Addition)', 'en' => 'Rear Hold'],
            ],
            'retired_2017' => [
                ['name' => 'Daki Age', 'kanji' => '抱上', 'type' => 'Koshi-waza (Removed in 2017)', 'en' => 'High Lift — removed from official 100 list (prohibited for safety)'],
            ],
            'katame_32' => [
                'Osaekomi-Waza (抑込技 · 10)' => [
                    ['name' => 'Kesa-gatame', 'kanji' => '袈裟固', 'en' => 'Scarf Hold'],
                    ['name' => 'Kuzure-kesa-gatame', 'kanji' => '崩袈裟固', 'en' => 'Broken Scarf Hold'],
                    ['name' => 'Ushiro-kesa-gatame', 'kanji' => '後袈裟固', 'en' => 'Reverse Scarf Hold'],
                    ['name' => 'Kata-gatame', 'kanji' => '肩固', 'en' => 'Shoulder Hold'],
                    ['name' => 'Kami-shiho-gatame', 'kanji' => '上四方固', 'en' => 'Upper Four-Quarter Hold'],
                    ['name' => 'Kuzure-kami-shiho-gatame', 'kanji' => '崩上四方固', 'en' => 'Broken Upper Four-Quarter Hold'],
                    ['name' => 'Yoko-shiho-gatame', 'kanji' => '横四方固', 'en' => 'Side Four-Quarter Hold'],
                    ['name' => 'Tate-shiho-gatame', 'kanji' => '縦四方固', 'en' => 'Vertical Four-Quarter Hold'],
                    ['name' => 'Uki-gatame', 'kanji' => '浮固', 'en' => 'Floating Hold (Added 2017)'],
                    ['name' => 'Ura-gatame', 'kanji' => '裏固', 'en' => 'Rear Hold (Added 2017)'],
                ],
                'Shime-Waza (絞技 · 12)' => [
                    ['name' => 'Nami-juji-jime', 'kanji' => '並十字絞', 'en' => 'Normal Cross Strangle'],
                    ['name' => 'Gyaku-juji-jime', 'kanji' => '逆十字絞', 'en' => 'Reverse Cross Strangle'],
                    ['name' => 'Kata-juji-jime', 'kanji' => '片十字絞', 'en' => 'Half Cross Strangle'],
                    ['name' => 'Hadaka-jime', 'kanji' => '裸絞', 'en' => 'Naked Strangle'],
                    ['name' => 'Okuri-eri-jime', 'kanji' => '送襟絞', 'en' => 'Sliding Lapel Strangle'],
                    ['name' => 'Kataha-jime', 'kanji' => '片羽絞', 'en' => 'Single-Wing Strangle'],
                    ['name' => 'Katate-jime', 'kanji' => '片手絞', 'en' => 'One-Hand Strangle'],
                    ['name' => 'Ryote-jime', 'kanji' => '両手絞', 'en' => 'Two-Hand Strangle'],
                    ['name' => 'Sode-guruma-jime', 'kanji' => '袖車絞', 'en' => 'Sleeve-Wheel Strangle'],
                    ['name' => 'Tsukkomi-jime', 'kanji' => '突込絞', 'en' => 'Thrust Strangle'],
                    ['name' => 'Sankaku-jime', 'kanji' => '三角絞', 'en' => 'Triangle Strangle'],
                    ['name' => 'Do-jime', 'kanji' => '胴絞', 'en' => 'Trunk Squeeze (Kinshi-waza · Illegal)'],
                ],
                'Kansetsu-Waza (関節技 · 10)' => [
                    ['name' => 'Ude-garami', 'kanji' => '腕緘', 'en' => 'Entangled Armlock'],
                    ['name' => 'Ude-hishigi-juji-gatame', 'kanji' => '腕挫十字固', 'en' => 'Cross Armlock'],
                    ['name' => 'Ude-hishigi-ude-gatame', 'kanji' => '腕挫腕固', 'en' => 'Straight Armlock'],
                    ['name' => 'Ude-hishigi-hiza-gatame', 'kanji' => '腕挫膝固', 'en' => 'Knee Armlock'],
                    ['name' => 'Ude-hishigi-waki-gatame', 'kanji' => '腕挫腋固', 'en' => 'Armpit Armlock'],
                    ['name' => 'Ude-hishigi-hara-gatame', 'kanji' => '腕挫腹固', 'en' => 'Stomach Armlock'],
                    ['name' => 'Ude-hishigi-ashi-gatame', 'kanji' => '腕挫脚固', 'en' => 'Leg Armlock'],
                    ['name' => 'Ude-hishigi-te-gatame', 'kanji' => '腕挫手固', 'en' => 'Hand Armlock'],
                    ['name' => 'Ude-hishigi-sankaku-gatame', 'kanji' => '腕挫三角固', 'en' => 'Triangle Armlock'],
                    ['name' => 'Ashi-garami', 'kanji' => '足緘', 'en' => 'Leg Entanglement (Kinshi-waza · Illegal)'],
                ],
            ],
        ],
    ];
}

/** Additional Waza: Renraku-Waza (Combinations) & Kaeshi-Waza (Counters) mapped across all 40 Gokyo */
function additional_waza_library(): array {
    return [
        'ikkyo' => [
            'name' => 'Dai-Ikkyo (1st Group · 第一教)',
            'grade' => '5th Kyu (Yellow)',
            'rows' => [
                [
                    'throw' => 'De Ashi Harai', 'kanji' => '出足払',
                    'renraku_into' => 'Ko-uchi-gari (小内刈) → De-ashi-harai; or O-uchi-gari (大内刈) → De-ashi-harai',
                    'renraku_out' => 'De-ashi-harai → O-soto-gari (大外刈), Tai-otoshi (体落), or Seoi-nage (背負投)',
                    'kaeshi_against' => 'Tsubame-gaeshi (燕返 · Swallow Counter) or Sasae-tsurikomi-ashi (支釣込足)',
                    'kaeshi_resulting' => 'Counters advancing Ko-uchi-gari / O-uchi-gari step-in or linear lapel drive',
                ],
                [
                    'throw' => 'Hiza Guruma', 'kanji' => '膝車',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Hiza-guruma; or De-ashi-harai (出足払) → Hiza-guruma',
                    'renraku_out' => 'Hiza-guruma → O-soto-gari (大外刈), Harai-goshi (払腰), or Ko-uchi-gari (小内刈)',
                    'kaeshi_against' => 'Ko-uchi-gari (小内刈), O-uchi-gari (大内刈), or Hiza-guruma reversal',
                    'kaeshi_resulting' => 'Counters forward rush / Tai-otoshi or Seoi-nage step-around',
                ],
                [
                    'throw' => 'Sasae Tsurikomi Ashi', 'kanji' => '支釣込足',
                    'renraku_into' => 'O-soto-gari (大外刈) → Sasae-tsurikomi-ashi; or Ko-uchi-gari (小内刈) → Sasae',
                    'renraku_out' => 'Sasae-tsurikomi-ashi → O-soto-gari (大外刈), Harai-goshi (払腰), or Uchi-mata (内股)',
                    'kaeshi_against' => 'Ko-uchi-gari (小内刈) or O-uchi-gari (大内刈) on Tori\'s supporting leg',
                    'kaeshi_resulting' => 'Counters O-soto-gari entry, De-ashi-harai, or forward-charging hip throws',
                ],
                [
                    'throw' => 'Uki Goshi', 'kanji' => '浮腰',
                    'renraku_into' => 'Ko-uchi-gari (小内刈) → Uki-goshi; or De-ashi-harai (出足払) → Uki-goshi',
                    'renraku_out' => 'Uki-goshi → O-uchi-gari (大内刈), Ko-soto-gake (小外掛), or Harai-goshi (払腰)',
                    'kaeshi_against' => 'Ushiro-goshi (後腰), Utsuri-goshi (移腰), or Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters aggressive forward push or high collar rush (Nage-no-Kata principle)',
                ],
                [
                    'throw' => 'Osoto Gari', 'kanji' => '大外刈',
                    'renraku_into' => 'Sasae-tsurikomi-ashi (支釣込足) → O-soto-gari; or Ko-uchi-gari (小内刈) → O-soto-gari',
                    'renraku_out' => 'O-soto-gari → Sasae-tsurikomi-ashi (支釣込足), Harai-goshi (払腰), or O-soto-otoshi (大外落)',
                    'kaeshi_against' => 'O-soto-gaeshi (大外返) or Nidan-ko-soto-gake / Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters failed De-ashi-harai, Hiza-guruma, or shallow Ko-uchi-gari',
                ],
                [
                    'throw' => 'O Goshi', 'kanji' => '大腰',
                    'renraku_into' => 'O-uchi-gari (大内刈) → O-goshi; or Ko-uchi-gari (小内刈) → O-goshi',
                    'renraku_out' => 'O-goshi → Ko-uchi-gari (小内刈), O-uchi-gari (大内刈), or Uchi-mata (内股)',
                    'kaeshi_against' => 'Ushiro-goshi (後腰), Utsuri-goshi (移腰), Ura-nage (裏投), or Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters over-committed forward lapel drive or failed Ko-soto-gake',
                ],
                [
                    'throw' => 'Ouchi Gari', 'kanji' => '大内刈',
                    'renraku_into' => 'Seoi-nage (背負投) feint → O-uchi-gari; or Tai-otoshi (体落) → O-uchi-gari',
                    'renraku_out' => 'O-uchi-gari → Uchi-mata (内股), Seoi-nage (背負投), Tai-otoshi (体落), or Ko-uchi-gari (小内刈)',
                    'kaeshi_against' => 'O-uchi-gaeshi (大内返), Sasae-tsurikomi-ashi (支釣込足), or Tomoe-nage (巴投)',
                    'kaeshi_resulting' => 'Counters Hiza-guruma, Sasae-tsurikomi-ashi, or stalled forward turn-ins',
                ],
                [
                    'throw' => 'Seoi Nage', 'kanji' => '背負投',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Seoi-nage; or Ko-uchi-gari (小内刈) → Seoi-nage',
                    'renraku_out' => 'Seoi-nage → Ko-uchi-makikomi (小内巻込), O-uchi-gari (大内刈), or Ko-uchi-gari (小内刈)',
                    'kaeshi_against' => 'Tani-otoshi (谷落), Ura-nage (裏投), Sumi-gaeshi (隅返), or Okuri-eri-jime (送襟絞)',
                    'kaeshi_resulting' => 'Counters heavy forward push or high over-the-back collar reach',
                ],
            ],
        ],

        'nikyo' => [
            'name' => 'Dai-Nikyo (2nd Group · 第二教)',
            'grade' => '4th Kyu (Orange)',
            'rows' => [
                [
                    'throw' => 'Ko Soto Gari', 'kanji' => '小外刈',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Ko-soto-gari; or Uchi-mata (内股) feint → Ko-soto-gari',
                    'renraku_out' => 'Ko-soto-gari → O-uchi-gari (大内刈), Tai-otoshi (体落), or Uchi-mata (内股)',
                    'kaeshi_against' => 'O-uchi-gari (大内刈), Uchi-mata (内股), or Tsubame-style re-sweep',
                    'kaeshi_resulting' => 'Counters De-ashi-harai step-back or wide-stance Tai-otoshi entry',
                ],
                [
                    'throw' => 'Ko Uchi Gari', 'kanji' => '小内刈',
                    'renraku_into' => 'Seoi-nage (背負投) → Ko-uchi-gari; or O-uchi-gari (大内刈) → Ko-uchi-gari',
                    'renraku_out' => 'Ko-uchi-gari → Ippon-seoi-nage (一本背負投), O-soto-gari (大外刈), or Uchi-mata (内股)',
                    'kaeshi_against' => 'Ko-uchi-gaeshi (小内返), De-ashi-harai (出足払), or Hiza-guruma (膝車)',
                    'kaeshi_resulting' => 'Counters Hiza-guruma, Sasae-tsurikomi-ashi, or stepped-out O-goshi',
                ],
                [
                    'throw' => 'Koshi Guruma', 'kanji' => '腰車',
                    'renraku_into' => 'Ko-uchi-gari (小内刈) → Koshi-guruma; or O-uchi-gari (大内刈) → Koshi-guruma',
                    'renraku_out' => 'Koshi-guruma → O-uchi-gari (大内刈), Ko-soto-gake (小外掛), or Makikomi transition',
                    'kaeshi_against' => 'Ushiro-goshi (後腰), Tani-otoshi (谷落), or Ura-nage (裏投)',
                    'kaeshi_resulting' => 'Counters ducking head position or high over-the-shoulder reach',
                ],
                [
                    'throw' => 'Tsurikomi Goshi', 'kanji' => '釣込腰',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Tsurikomi-goshi; or De-ashi-harai (出足払) → Tsurikomi-goshi',
                    'renraku_out' => 'Tsurikomi-goshi → O-uchi-gari (大内刈), Ko-uchi-gari (小内刈), or Tai-otoshi (体落)',
                    'kaeshi_against' => 'Utsuri-goshi (移腰), Ushiro-goshi (後腰), or Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters stiff-arm forward pressure (using lifting fishing action)',
                ],
                [
                    'throw' => 'Okuri Ashi Harai', 'kanji' => '送足払',
                    'renraku_into' => 'Harai-tsurikomi-ashi (払釣込足) → Okuri-ashi-harai; or lateral Tai-sabaki feint → Okuri-ashi-harai',
                    'renraku_out' => 'Okuri-ashi-harai → Tai-otoshi (体落), Harai-goshi (払腰), or O-soto-gari (大外刈)',
                    'kaeshi_against' => 'Tsubame-gaeshi (燕返) or stepping over into O-uchi-gari (大内刈)',
                    'kaeshi_resulting' => 'Counters side-stepping escape from Uchi-mata or Harai-goshi',
                ],
                [
                    'throw' => 'Tai Otoshi', 'kanji' => '体落',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Tai-otoshi; or Ko-uchi-gari (小内刈) → Tai-otoshi',
                    'renraku_out' => 'Tai-otoshi → O-uchi-gari (大内刈), Ko-uchi-gari (小内刈), or Uchi-mata (内股)',
                    'kaeshi_against' => 'Ko-soto-gari (小外刈), Yoko-guruma (横車), Tani-otoshi (谷落), or step-over O-uchi-gari',
                    'kaeshi_resulting' => 'Counters advancing O-soto-gari step-in or over-committed lapel pull',
                ],
                [
                    'throw' => 'Harai Goshi', 'kanji' => '払腰',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Harai-goshi; or Sasae-tsurikomi-ashi (支釣込足) → Harai-goshi',
                    'renraku_out' => 'Harai-goshi → O-soto-gari (大外刈), O-uchi-gari (大内刈), or Harai-makikomi (払巻込)',
                    'kaeshi_against' => 'Harai-goshi-gaeshi (払腰返), Ushiro-goshi (後腰), Utsuri-goshi (移腰), or Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters failed O-soto-gari or off-balance Koshi-waza step-around',
                ],
                [
                    'throw' => 'Uchi Mata', 'kanji' => '内股',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Uchi-mata; or Ko-uchi-gari (小内刈) → Uchi-mata',
                    'renraku_out' => 'Uchi-mata → Ko-uchi-gari (小内刈), O-uchi-gari (大内刈), Tai-otoshi (体落), or Sumi-gaeshi (隅返)',
                    'kaeshi_against' => 'Uchi-mata-sukashi (内股すかし), Uchi-mata-gaeshi (内股返), Te-guruma / Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters deep Ko-soto-gake or square-footed defensive posture',
                ],
            ],
        ],

        'sankyo' => [
            'name' => 'Dai-Sankyo (3rd Group · 第三教)',
            'grade' => '3rd Kyu (Green)',
            'rows' => [
                [
                    'throw' => 'Ko Soto Gake', 'kanji' => '小外掛',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Ko-soto-gake; or Hane-goshi (跳腰) → Ko-soto-gake',
                    'renraku_out' => 'Ko-soto-gake → O-soto-gari (大外刈), Uchi-mata (内股), or Tani-otoshi (谷落)',
                    'kaeshi_against' => 'Uchi-mata (内股), Harai-goshi (払腰), or O-goshi (大腰)',
                    'kaeshi_resulting' => 'Counters O-soto-gari, Tai-otoshi, or forward hip entry when Uke plants outside foot',
                ],
                [
                    'throw' => 'Tsuri Goshi', 'kanji' => '釣腰',
                    'renraku_into' => 'Ko-uchi-gari (小内刈) → Tsuri-goshi; or O-uchi-gari (大内刈) → Tsuri-goshi',
                    'renraku_out' => 'Tsuri-goshi → O-uchi-gari (大内刈), Sumi-gaeshi (隅返), or Soto-makikomi (外巻込)',
                    'kaeshi_against' => 'Ushiro-goshi (後腰), Utsuri-goshi (移腰), or Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters bent-over defensive posture or failed Seoi-nage (over-back belt grip)',
                ],
                [
                    'throw' => 'Yoko Otoshi', 'kanji' => '横落',
                    'renraku_into' => 'O-soto-gari (大外刈) → Yoko-otoshi; or De-ashi-harai (出足払) → Yoko-otoshi',
                    'renraku_out' => 'Yoko-otoshi → Ne-waza transition (Yoko-shiho-gatame / Juji-gatame)',
                    'kaeshi_against' => 'Step-over into Osaekomi (Kesa-gatame) or O-uchi-gari before drop',
                    'kaeshi_resulting' => 'Counters lateral push, side-stepping defense, or stalled Ashi-waza',
                ],
                [
                    'throw' => 'Ashi Guruma', 'kanji' => '足車',
                    'renraku_into' => 'Ko-uchi-gari (小内刈) → Ashi-guruma; or O-uchi-gari (大内刈) → Ashi-guruma',
                    'renraku_out' => 'Ashi-guruma → O-soto-gari (大外刈), Harai-goshi (払腰), or Tai-otoshi (体落)',
                    'kaeshi_against' => 'Tani-otoshi (谷落), Ko-soto-gari (小外刈), or Harai-goshi-gaeshi (払腰返)',
                    'kaeshi_resulting' => 'Counters stepping forward out of Ko-uchi-gari / O-uchi-gari (open for dojo notes)',
                ],
                [
                    'throw' => 'Hane Goshi', 'kanji' => '跳腰',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Hane-goshi; or Ko-uchi-gari (小内刈) → Hane-goshi',
                    'renraku_out' => 'Hane-goshi → Hane-makikomi (跳巻込), O-soto-gari (大外刈), or O-uchi-gari (大内刈)',
                    'kaeshi_against' => 'Hane-goshi-gaeshi (跳腰返), Ushiro-goshi (後腰), or Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters stiff-hip reaction against O-uchi-gari (open for dojo counter notes)',
                ],
                [
                    'throw' => 'Harai Tsurikomi Ashi', 'kanji' => '払釣込足',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Harai-tsurikomi-ashi; or O-soto-gari (大外刈) → Harai-tsurikomi-ashi',
                    'renraku_out' => 'Harai-tsurikomi-ashi → O-soto-gari (大外刈), Tai-otoshi (体落), or Uchi-mata (内股)',
                    'kaeshi_against' => 'Tsubame-gaeshi (燕返) or Ko-uchi-gari (小内刈)',
                    'kaeshi_resulting' => 'Counters retreating footwork or evasive back-step from forward throws',
                ],
                [
                    'throw' => 'Tomoe Nage', 'kanji' => '巴投',
                    'renraku_into' => 'Ko-uchi-gari (小内刈) → Tomoe-nage; or O-uchi-gari (大内刈) → Tomoe-nage',
                    'renraku_out' => 'Tomoe-nage → Juji-gatame (腕挫十字固) or Yoko-tomoe-nage transition',
                    'kaeshi_against' => 'Ko-uchi-gari (小内刈) step-past into Osaekomi, or hip-sprawl guard pass',
                    'kaeshi_resulting' => 'Counters heavy forward drive, O-uchi-gari pressure, or stiff bent-over stance',
                ],
                [
                    'throw' => 'Kata Guruma', 'kanji' => '肩車',
                    'renraku_into' => 'Ko-uchi-gari (小内刈) → Kata-guruma; or O-uchi-gari (大内刈) → Kata-guruma',
                    'renraku_out' => 'Kata-guruma → Sumi-gaeshi (隅返), Ko-uchi-makikomi (小内巻込), or Yoko-otoshi (横落)',
                    'kaeshi_against' => 'Tawara-gaeshi (俵返), Sumi-gaeshi (隅返), or Hikikomi-gaeshi (引込返)',
                    'kaeshi_resulting' => 'Counters high collar grip or over-reaching sleeve pull (modern drop Kata-guruma)',
                ],
            ],
        ],

        'yonkyo' => [
            'name' => 'Dai-Yonkyo (4th Group · 第四教)',
            'grade' => '2nd Kyu (Blue)',
            'rows' => [
                [
                    'throw' => 'Sumi Gaeshi', 'kanji' => '隅返',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Sumi-gaeshi; or Uchi-mata (内股) → Sumi-gaeshi',
                    'renraku_out' => 'Sumi-gaeshi → Tate-shiho-gatame (縦四方固) or Juji-gatame (腕挫十字固)',
                    'kaeshi_against' => 'Sprawl / step-around into Yoko-shiho-gatame or O-uchi-gari counter',
                    'kaeshi_resulting' => 'Counters Seoi-nage, Kata-guruma, single-leg / bent-over defensive posture',
                ],
                [
                    'throw' => 'Tani Otoshi', 'kanji' => '谷落',
                    'renraku_into' => 'Ko-soto-gake (小外掛) → Tani-otoshi; or O-soto-gari (大外刈) → Tani-otoshi',
                    'renraku_out' => 'Tani-otoshi → Yoko-shiho-gatame (横四方固) or Kesa-gatame (袈裟固)',
                    'kaeshi_against' => 'Uchi-mata (内股) step-in or O-uchi-gari (大内刈) before Tori drops',
                    'kaeshi_resulting' => 'Classic universal counter against Seoi-nage, Tai-otoshi, Harai-goshi, Uchi-mata, O-goshi & O-soto-gari',
                ],
                [
                    'throw' => 'Hane Makikomi', 'kanji' => '跳巻込',
                    'renraku_into' => 'Hane-goshi (跳腰) → Hane-makikomi; or O-uchi-gari (大内刈) → Hane-makikomi',
                    'renraku_out' => 'Hane-makikomi → Kesa-gatame (袈裟固) / Kuzure-kesa-gatame',
                    'kaeshi_against' => 'Ushiro-goshi (後腰), Tani-otoshi (谷落), or stepping behind to take back (Okuri-eri-jime)',
                    'kaeshi_resulting' => 'Primarily offensive / continuation throw (open for dojo counter notes)',
                ],
                [
                    'throw' => 'Sukui Nage', 'kanji' => '掬投',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Sukui-nage (traditional / Te-guruma variant)',
                    'renraku_out' => 'Sukui-nage → Kami-shiho-gatame (上四方固) or Yoko-shiho-gatame',
                    'kaeshi_against' => 'Sumi-gaeshi (隅返) or sprawled hip block into Tawara-gaeshi',
                    'kaeshi_resulting' => 'Classic counter against Uchi-mata, Harai-goshi, or high hip throws (traditional rules)',
                ],
                [
                    'throw' => 'Utsuri Goshi', 'kanji' => '移腰',
                    'renraku_into' => 'Baiting Uke\'s Koshi-waza / O-goshi entry → Utsuri-goshi',
                    'renraku_out' => 'Utsuri-goshi → O-uchi-gari (大内刈) or Ko-soto-gake (小外掛) if lift stalls',
                    'kaeshi_against' => 'Hip drop / Tani-otoshi (谷落) or Ko-uchi-gari before lift',
                    'kaeshi_resulting' => 'Canonical counter against O-goshi, Uki-goshi, Harai-goshi, Hane-goshi & Tsurikomi-goshi',
                ],
                [
                    'throw' => 'O Guruma', 'kanji' => '大車',
                    'renraku_into' => 'Ko-uchi-gari (小内刈) → O-guruma; or O-uchi-gari (大内刈) → O-guruma',
                    'renraku_out' => 'O-guruma → O-soto-gari (大外刈), Harai-goshi (払腰), or Ashi-guruma (足車)',
                    'kaeshi_against' => 'Tani-otoshi (谷落), Ushiro-goshi (後腰), or Ko-soto-gari',
                    'kaeshi_resulting' => 'Counters high upright stance stepping forward (open for dojo counter notes)',
                ],
                [
                    'throw' => 'Soto Makikomi', 'kanji' => '外巻込',
                    'renraku_into' => 'O-goshi (大腰) / Harai-goshi (払腰) → Soto-makikomi',
                    'renraku_out' => 'Soto-makikomi → Kuzure-kesa-gatame (崩袈裟固) / Waki-gatame',
                    'kaeshi_against' => 'Tani-otoshi (谷落), Ushiro-goshi (後腰), or rear strangle transition',
                    'kaeshi_resulting' => 'Counters stiff outside sleeve post or stalled turn-in defense',
                ],
                [
                    'throw' => 'Uki Otoshi', 'kanji' => '浮落',
                    'renraku_into' => 'Forward pull / Tai-otoshi (体落) setup → Uki-otoshi',
                    'renraku_out' => 'Uki-otoshi → Sumi-otoshi (隅落) or Ne-waza pin',
                    'kaeshi_against' => 'Reverse weight shift into Ko-uchi-gari or O-uchi-gari',
                    'kaeshi_resulting' => 'Counters over-committed forward push or aggressive lunging step',
                ],
            ],
        ],

        'gokyo' => [
            'name' => 'Dai-Gokyo (5th Group · 第五教)',
            'grade' => '1st Kyu (Brown)',
            'rows' => [
                [
                    'throw' => 'Osoto Guruma', 'kanji' => '大外車',
                    'renraku_into' => 'O-soto-gari (大外刈) → O-soto-guruma; or Sasae-tsurikomi-ashi → O-soto-guruma',
                    'renraku_out' => 'O-soto-guruma → Harai-goshi (払腰), O-soto-makikomi (大外巻込), or Kesa-gatame',
                    'kaeshi_against' => 'O-soto-gaeshi (大外返) or Tani-otoshi (谷落)',
                    'kaeshi_resulting' => 'Counters failed O-soto-gari when Uke steps back with near leg',
                ],
                [
                    'throw' => 'Uki Waza', 'kanji' => '浮技',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Uki-waza; or Ko-uchi-gari (小内刈) → Uki-waza',
                    'renraku_out' => 'Uki-waza → Juji-gatame (腕挫十字固) or Yoko-shiho-gatame',
                    'kaeshi_against' => 'Step-over guard pass into Osaekomi',
                    'kaeshi_resulting' => 'Counters diagonal forward drive or heavy stiff-arm push (Nage-no-Kata)',
                ],
                [
                    'throw' => 'Yoko Wakare', 'kanji' => '横分',
                    'renraku_into' => 'Tai-otoshi (体落) feint → Yoko-wakare; or Sasae-tsurikomi-ashi → Yoko-wakare',
                    'renraku_out' => 'Yoko-wakare → Kami-shiho-gatame (上四方固) or Juji-gatame',
                    'kaeshi_against' => 'Back-step & sprawl into Osaekomi',
                    'kaeshi_resulting' => 'Counters strong forward resistance or high collar pull',
                ],
                [
                    'throw' => 'Yoko Guruma', 'kanji' => '横車',
                    'renraku_into' => 'Baiting Uke\'s forward turn-in → Yoko-guruma',
                    'renraku_out' => 'Yoko-guruma → Kesa-gatame / Juji-gatame transition',
                    'kaeshi_against' => 'Stop-block hips & settle into Yoko-shiho-gatame',
                    'kaeshi_resulting' => 'Canonical counter against Uchi-mata, Harai-goshi, O-goshi, Tai-otoshi & Koshi-guruma',
                ],
                [
                    'throw' => 'Ushiro Goshi', 'kanji' => '後腰',
                    'renraku_into' => 'Baiting Uke\'s Koshi-waza entry → Ushiro-goshi',
                    'renraku_out' => 'Ushiro-goshi → Tani-otoshi (谷落) or Ko-soto-gake if Uke drops hips',
                    'kaeshi_against' => 'Uchi-mata / O-uchi-gari hook before Tori lifts',
                    'kaeshi_resulting' => 'Canonical counter against O-goshi, Uki-goshi, Harai-goshi, Hane-goshi & Seoi-nage',
                ],
                [
                    'throw' => 'Ura Nage', 'kanji' => '裏投',
                    'renraku_into' => 'Bear-hug / body-lock transition → Ura-nage',
                    'renraku_out' => 'Ura-nage → Yoko-shiho-gatame (横四方固)',
                    'kaeshi_against' => 'O-uchi-gari (大内刈) leg vine / inside hook to prevent arch',
                    'kaeshi_resulting' => 'Canonical counter against Seoi-nage, O-goshi, Koshi-guruma, Harai-goshi & Uchi-mata',
                ],
                [
                    'throw' => 'Sumi Otoshi', 'kanji' => '隅落',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Sumi-otoshi; or Ko-uchi-gari (小内刈) → Sumi-otoshi',
                    'renraku_out' => 'Sumi-otoshi → O-soto-gari (大外刈) or Yoko-shiho-gatame',
                    'kaeshi_against' => 'Step-out recovery into Ko-uchi-gari',
                    'kaeshi_resulting' => 'Counters stalled Koshi-waza, Tai-otoshi, or rearward corner off-balancing',
                ],
                [
                    'throw' => 'Yoko Gake', 'kanji' => '横掛',
                    'renraku_into' => 'O-uchi-gari (大内刈) → Yoko-gake; or Ko-soto-gake (小外掛) → Yoko-gake',
                    'renraku_out' => 'Yoko-gake → Kesa-gatame (袈裟固) / Yoko-shiho-gatame',
                    'kaeshi_against' => 'Step back / hip-turn into O-soto-gaeshi or Osaekomi',
                    'kaeshi_resulting' => 'Counters advancing linear attack or over-committed foot sweep (Nage-no-Kata)',
                ],
            ],
        ],
    ];
}

/** Historical Forms: Tenjin Shin'yō-ryū & Tenshin Shōden Katori Shintō-ryū */
function historical_forms_library(): array {
    return [
        'tenjin_shinyo_ryu' => [
            'name' => "Tenjin Shin'yō-ryū Jūjutsu",
            'kanji' => '天神真楊流柔術',
            'motto_kanji' => '柔軟なる身をもって、身体の中心を正す。相手の気力を剥がし、逆らわずよく変化に応じ、気（虚）をついて崩し制する。',
            'motto_romaji' => '“Junan naru miomote, karada no chushin o tadasu. Aite no kiryoku no hagashi, sakara wa zu yoku henka ni ouji, ki o tsuite kuzushi seisuru.”',
            'motto_english' => 'With a soft and flexible body, keep the center of the body upright and true. Strip away the opponent\'s vigor without opposing force directly; adapt fluidly to every change, seize the opening, break their balance, and control.',
            'motto_author' => 'Iso Mataemon (磯又右衛門)',
            'founded' => 'Founded early 19th century (c. 1830) by Iso Mataemon Ryūkansai Masatari (磯又右衛門柳関斎源正足)',
            'lineage' => "One of the two principal Koryū Jūjutsu traditions mastered by Jigoro Kano (alongside Kitō-ryū) prior to founding Kodokan Judo in 1882. Kano studied under Fukuda Hachinosuke and Iso Masatomo, inheriting Tenjin Shin'yō-ryū's mastery of Atemi-waza (striking vital points), Shime-waza (strangles), Katame-waza (grappling), and Kappō (resuscitation).",
            'levels' => [
                [
                    'num' => '1',
                    'title' => 'SHODAN IDORI · SHODAN TACHIAI',
                    'kanji' => '初段居捕 · 初段立合',
                    'romaji' => 'Shodan Idori (10 forms) & Shodan Tachiai (10 forms)',
                    'english' => 'First Level Seated Grappling & First Level Standing Forms',
                    'summary' => 'Foundational kneeling (Idori) and standing (Tachiai) self-defense kata teaching posture, vital-point strikes (atemi), lapel escapes, wrist/arm controls, and early throws.',
                    'examples' => 'Idori (e.g. Shingi, Ryōte-dori, Furi-hanashi, Hiki-otoshi, Munadori, Katate-dori, Ryō-eri-dori, Ushiro-dori, etc.) · Tachiai (e.g. Yukichigai, Hiki-otoshi, Kesa-otoshi, Te-hodoki, etc.)',
                ],
                [
                    'num' => '2',
                    'title' => 'CHUDAN IDORI · CHUDAN TACHIAI',
                    'kanji' => '中段居捕 · 中段立合',
                    'romaji' => 'Chūdan Idori (14 forms) & Chūdan Tachiai (14 forms)',
                    'english' => 'Intermediate Seated & Intermediate Standing Forms',
                    'summary' => 'Intermediate curriculum introducing more complex close-quarters engagements, counter-throws, strangle transitions, and defenses against committed grabs and strikes.',
                    'examples' => 'Chūdan Idori (14 seated forms) & Chūdan Tachiai (14 standing forms including early precursors to Kodokan hip, shoulder, and sacrifice mechanics).',
                ],
                [
                    'num' => '3',
                    'title' => 'SHIAI URA · NAGESUTE · RANDORI',
                    'kanji' => '試合裏 · 投捨 · 乱捕',
                    'romaji' => 'Shiai-Ura (Match/Reverse), Nagesute (20 Throwing Forms) & Randori (Free Practice)',
                    'english' => 'Reverse / Contest Applications, Throwing & Sacrifice Forms, and Free Sparring',
                    'summary' => 'Dynamic live-application tier: Shiai-ura (hidden/reverse variations for contests), Nagesute (decisive throwing and sacrifice forms), and Randori (free sparring — a direct inspiration for Kodokan Judo randori).',
                    'examples' => 'Nagesute throwing & sutemi sequences, Shiai-ura counters, and Randori-no-waza free-practice drills.',
                ],
                [
                    'num' => '4',
                    'title' => 'GOKUI JODAN TACHIAI · GOKUI JODAN IDORI',
                    'kanji' => '極意上段立合 · 極意上段居捕',
                    'romaji' => 'Gokui Jōdan Tachiai & Gokui Jōdan Idori',
                    'english' => 'Highest / Secret Transmission Standing & Seated Forms',
                    'summary' => 'Advanced master-level (Gokui / Menkyo) standing and kneeling forms addressing armed threats (tanto/sword), multiple-angle escapes, and decisive incapacitation.',
                    'examples' => 'Jōdan Tachiai & Jōdan Idori (Gokui / Mokuroku secret transmissions).',
                ],
                [
                    'num' => '5',
                    'title' => 'GOHON · KUDEN · KAPPOU',
                    'kanji' => '五本 · 口伝 · 活法',
                    'romaji' => 'Gohon (Five Core Forms), Kuden (Oral Transmissions) & Kappō (Resuscitation Arts)',
                    'english' => 'The Five Highest Forms, Oral Teachings & Traditional Resuscitation',
                    'summary' => 'The pinnacle of Tenjin Shin\'yō-ryū: Gohon (five distilled master forms), Kuden (direct teacher-to-disciple oral instruction on timing, kuzushi, and kyūsho), and Kappō / Kuatsu (活法 — traditional resuscitation and restorative arts paired with Sappō 殺法).',
                    'examples' => 'Gohon (五本), Kuden (口伝), and Kappō (活法 · e.g. Sasoi-katsu, Eri-katsu, Kin-katsu).',
                ],
            ],
        ],

        'katori_shinto_ryu' => [
            'name' => 'Tenshin Shōden Katori Shintō-ryū',
            'kanji' => '天真正伝香取神道流',
            'motto_kanji' => '平法',
            'motto_kanji_note' => 'Heihō (平法 — “The Art of Peace”, as rendered by Shihan Risuke Ōtake · 大竹利典, emphasizing peace over warfare 兵法)',
            'motto_quote' => '“One who prevails against his opponent is superior to one who strikes down his opponent.”',
            'motto_author' => 'Iizasa Chōisai Ienao (飯篠長威斎家直 · Founder) & Risuke Ōtake (大竹利典 · Shihan)',
            'founded' => 'Founded c. 1447 (Muromachi period) by Iizasa Chōisai Ienao (飯篠長威斎家直) at Katori Jingū, Chiba Prefecture',
            'lineage' => 'One of the oldest documented, continuously transmitted comprehensive classical martial arts (Sōgō Bujutsu · 総合武術) of Japan. Designated an Intangible Cultural Property (無形文化財 · Mukei Bunkazai) of Chiba Prefecture in 1960.',
            'disciplines' => [
                [
                    'romaji' => 'Kenjutsu',
                    'kanji' => '剣術',
                    'english' => 'Swordsmanship',
                    'desc' => 'Core art of the school, practiced with wooden swords (bokutō): Omote-no-Tachi (4 forms), Gogyō-no-Tachi (5 forms), Gokui Shichijō-no-Tachi (3 forms), Ryōtō (4 two-sword forms), and Gokui Kodachi (3 short-sword forms).',
                ],
                [
                    'romaji' => 'Iaijutsu',
                    'kanji' => '居合術',
                    'english' => 'Sword Drawing',
                    'desc' => 'Rapid drawing and cutting from the scabbard (saya): Omote-no-Iai (6 kneeling forms), Tachi-iai (5 standing forms), and Gokui-no-Iai (5 advanced forms).',
                ],
                [
                    'romaji' => 'Naginatajutsu',
                    'kanji' => '薙刀術',
                    'english' => 'Halberd / Glaive Art',
                    'desc' => 'Sweeping polearm combat against swordsmen: Omote-no-Naginata (4 forms) and Gokui Shichijō-no-Naginata (3 forms).',
                ],
                [
                    'romaji' => 'Sōjutsu',
                    'kanji' => '槍術',
                    'english' => 'Spearmanship',
                    'desc' => 'Thrusting and deflecting combat with the long spear (yari): Omote-no-Yari (6 forms) and Hiden-no-Yari (2 forms).',
                ],
                [
                    'romaji' => 'Bōjutsu',
                    'kanji' => '棒術',
                    'english' => 'Staff Art',
                    'desc' => 'Six-foot hardwood staff (rokushakubō) techniques against sword: Omote-no-Bō (6 forms) and Gogyō-no-Bō (6 forms).',
                ],
                [
                    'romaji' => 'Jūjutsu',
                    'kanji' => '柔術',
                    'english' => 'Unarmed Combat (Yawara)',
                    'desc' => 'Close-quarters unarmed grappling, joint locks, pins, and battlefield disarming (36 traditional forms of Yawara / Jūjutsu).',
                ],
                [
                    'romaji' => 'Shurikenjutsu',
                    'kanji' => '手裏剣術',
                    'english' => 'Throwing Spike / Blade Art',
                    'desc' => 'Concealed straight-spike throwing (bō-shuriken) used for distraction, opening distance, or disabling an adversary (Omote, Gogyō, and Gokui sets).',
                ],
                [
                    'romaji' => 'Ninjutsu',
                    'kanji' => '忍術',
                    'english' => 'Espionage & Field Intelligence',
                    'desc' => 'Classical samurai intelligence gathering, reconnaissance, counter-espionage, stealth movement, and infiltration.',
                ],
                [
                    'romaji' => 'Chikujōjutsu',
                    'kanji' => '築城術',
                    'english' => 'Fortifications & Fieldcraft',
                    'desc' => 'Castle design, defensive earthworks, encampment layout (jinba), and battlefield engineering.',
                ],
                [
                    'romaji' => 'Gunbaihō',
                    'kanji' => '軍配法',
                    'english' => 'Troop Logistics & Strategy (Battle Fan)',
                    'desc' => 'Command strategy, troop deployment, logistics, and battlefield signaling traditionally directed with the iron war fan (gunbai · 軍配).',
                ],
                [
                    'romaji' => 'Tenmon Chirigaku',
                    'kanji' => '天文地理学',
                    'english' => 'Astronomy / Astrology & Geography',
                    'desc' => 'Classical military divination, celestial navigation, weather reading, seasonal timing, and tactical terrain analysis (chiri · 地理).',
                ],
            ],
        ],
    ];
}

/** Official Refereeing & Coaching Links & Resources */
function officiating_and_coaching_resources(): array {
    return [
        'refereeing' => [
            [
                'title' => 'IJF Sport and Organisation Rules (SOR) — Official PDF',
                'category' => 'International Judo Federation (IJF)',
                'url' => 'https://78884ca60822a34fb0e6-082b8fd5551e97bc65e327988b444396.ssl.cf3.rackcdn.com/up/2022/03/IJF_Sport_and_Organisation_Rul-1646858825.pdf',
                'filename' => 'IJF_Sport_and_Organisation_Rul-1646858825.pdf',
                'desc' => 'Comprehensive IJF competition rules, refereeing criteria, scoring definitions, shido & hansoku-make regulations, judogi control, and tournament organisation standards.',
            ],
            [
                'title' => 'Judo Australia — Refereeing Pathway & Resources',
                'category' => 'Judo Australia (JA)',
                'url' => 'https://www.ausjudo.com.au/refereeing/',
                'filename' => 'ausjudo.com.au/refereeing',
                'desc' => 'National referee accreditation framework, state/national clinic schedules, theoretical examination preparation, and Australian rule interpretations.',
            ],
        ],
        'coaching' => [
            [
                'title' => 'Judo Australia — Coach Accreditation',
                'category' => 'Judo Australia (JA)',
                'url' => 'https://www.ausjudo.com.au/coach-accreditation/',
                'filename' => 'ausjudo.com.au/coach-accreditation',
                'desc' => 'Official Judo Australia NCAS coaching accreditation courses (Assistant Coach, Club Coach, Senior Coach, High Performance), renewal requirements, and Shodan coaching prerequisites.',
            ],
        ],
    ];
}

/** Transitions from Tachi-Waza to Ne-Waza (立技から寝技への移行) */
function tachi_to_newaza_transitions(): array {
    return [
        [
            'category' => 'Forward Throw → Pin / Armlock (前投げからの移行)',
            'items' => [
                ['entry' => 'Seoi-nage / Ippon-seoi-nage (背負投・一本背負投)', 'transition' => 'Kesa-gatame (袈裟固) or Ude-hishigi-juji-gatame (腕挫十字固)', 'notes' => 'Maintain firm sleeve control through the throw; step straight into Kesa-gatame or drop shin across chest into Juji-gatame before Uke recovers elbows.'],
                ['entry' => 'Tai-otoshi (体落)', 'transition' => 'Kesa-gatame (袈裟固) or Ude-hishigi-ude-gatame (腕挫腕固)', 'notes' => 'Pull the trapped sleeve tight to your chest as Uke lands; slide hips into Kesa-gatame or lock the straight arm immediately.'],
                ['entry' => 'Harai-goshi / Uchi-mata (払腰・内股)', 'transition' => 'Kuzure-kesa-gatame (崩袈裟固), Waki-gatame (脇固), or Juji-gatame', 'notes' => 'Follow the rotational momentum onto the tatami without releasing hikite; settle chest-to-chest or spin directly into Juji-gatame.'],
                ['entry' => 'Failed Forward Turn-In vs Turtle (亀への移行)', 'transition' => 'Okuri-eri-jime (送襟絞), Koshi-jime (腰絞), or Ōten-gatame (横転固)', 'notes' => 'When Uke drops to belly/turtle to avoid a score, immediately feed the collar or roll over the far shoulder into Juji-gatame / strangle.'],
            ],
        ],
        [
            'category' => 'Rear Throw → Pin / Guard Pass (後ろ投げからの移行)',
            'items' => [
                ['entry' => 'O-soto-gari / O-soto-otoshi (大外刈・大外落)', 'transition' => 'Kesa-gatame (袈裟固) or Kami-shiho-gatame (上四方固)', 'notes' => 'Drive straight through the reap while pinning the lapel side; step past Uke\'s hips to secure Kesa-gatame or circle north to Kami-shiho-gatame.'],
                ['entry' => 'O-uchi-gari (大内刈)', 'transition' => 'Tate-shiho-gatame (縦四方固) or Yoko-shiho-gatame (横四方固)', 'notes' => 'Keep your reaping leg inside to split Uke\'s guard on impact, step over cleanly into mount (Tate-shiho) or clear the knee to side control.'],
                ['entry' => 'Ko-uchi-gari / Ko-soto-gake (小内刈・小外掛)', 'transition' => 'Matagi-nuki (Guard Pass) → Yoko-shiho-gatame (横四方固)', 'notes' => 'Follow Uke down with immediate hip pressure so their legs cannot close into full guard; cut knee across thigh into Yoko-shiho-gatame.'],
            ],
        ],
        [
            'category' => 'Sacrifice Throw & Counter → Submission / Pin (捨身技・返し技からの移行)',
            'items' => [
                ['entry' => 'Tomoe-nage (巴投)', 'transition' => 'Ude-hishigi-juji-gatame (腕挫十字固) or Tate-shiho-gatame (縦四方固)', 'notes' => 'If Uke lands beside you, throw legs across into immediate Juji-gatame; if Uke rolls through cleanly, follow forward into mount.'],
                ['entry' => 'Sumi-gaeshi / Hikikomi-gaeshi (隅返・引込返)', 'transition' => 'Tate-shiho-gatame (縦四方固) or Sankaku-jime (三角絞)', 'notes' => 'Ride the turnover momentum straight to the top position (Tate-shiho-gatame), or trap the arm/head into Sankaku-jime if Uke resists on knees.'],
                ['entry' => 'Tani-otoshi / Uki-waza (谷落・浮技)', 'transition' => 'Yoko-shiho-gatame (横四方固) or Kesa-gatame (袈裟固)', 'notes' => 'Stay glued to Uke\'s torso as they fall across your hips and roll smoothly onto top control.'],
            ],
        ],
    ];
}

/** Kodokan Atemi-Waza & Kyūsho (loaded from portal/app/data/atemi-waza-kyusho.json) */
function atemi_waza_library(): array {
    $file = APP_ROOT . '/app/data/atemi-waza-kyusho.json';
    if (is_readable($file)) {
        $decoded = json_decode((string)file_get_contents($file), true);
        if (is_array($decoded)) return $decoded;
    }
    return [];
}

/** Kodokan Kappō — Traditional Resuscitation & First-Aid Methods (loaded from portal/app/data/kappo.json) */
function kappo_library(): array {
    $file = APP_ROOT . '/app/data/kappo.json';
    if (is_readable($file)) {
        $decoded = json_decode((string)file_get_contents($file), true);
        if (is_array($decoded)) return $decoded;
    }
    return [];
}

/** Adaptive / Visually Impaired Tactile Extended Descriptions (loaded from portal/app/data/adaptive-descriptions.json) */
function adaptive_descriptions_library(): array {
    $file = APP_ROOT . '/app/data/adaptive-descriptions.json';
    if (is_readable($file)) {
        $decoded = json_decode((string)file_get_contents($file), true);
        if (is_array($decoded)) return $decoded;
    }
    return [];
}

/** Flat list of all Kodokan throwing & grappling technique names for Fight Record Winning Technique autocomplete */
function all_technique_names(): array {
    $names = [];
    foreach (gokyo_no_waza() as $grp) {
        foreach ($grp['throws'] as $t) {
            $names[] = $t['name'] . ' (' . $t['kanji'] . ')';
        }
    }
    $shim = shimmeisho_and_kodokan_library();
    foreach ($shim['kodokan_67_less_gokyo']['habukareta'] as $t) {
        $names[] = $t['name'] . ' (' . $t['kanji'] . ')';
    }
    foreach ($shim['kodokan_67_less_gokyo']['shinmeisho_19'] as $t) {
        $names[] = $t['name'] . ' (' . $t['kanji'] . ')';
    }
    foreach ($shim['kodokan_100_less_gokyo']['new_2017_additions'] as $t) {
        $names[] = $t['name'] . ' (' . $t['kanji'] . ')';
    }
    foreach (katame_waza_library() as $cat) {
        foreach ($cat['techniques'] as $t) {
            $names[] = $t['name'] . ' (' . $t['kanji'] . ')';
        }
    }
    return array_values(array_unique($names));
}
