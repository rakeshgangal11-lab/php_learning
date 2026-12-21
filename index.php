<?php
declare(strict_types=1);
session_start();

$supportedLanguages = ['en', 'hi'];
if (isset($_GET['lang']) && in_array($_GET['lang'], $supportedLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'en';

$translations = [
    'en' => [
        'brand' => 'PHP Learning Hub', 'home' => 'Home', 'courses' => 'Courses',
        'about' => 'About', 'sign_in' => 'Student Login', 'badge' => 'Learn PHP from zero to confident',
        'hero_title' => 'Your journey to <span>PHP mastery</span> starts here.',
        'hero_text' => 'Learn step by step with simple explanations, real code examples, quizzes and hands-on practice. Learn at your own pace, on any device.',
        'explore' => 'Explore PHP course', 'how' => 'How learning works',
        'stat_modules' => 'Learning modules', 'stat_lessons' => 'Planned lessons', 'stat_free' => 'Free learning',
        'path_label' => 'YOUR LEARNING PATH', 'path_title' => 'Everything you need to learn PHP',
        'path_text' => 'Follow the modules in order or jump to a topic you want to practise.',
        'search' => 'Search PHP topics...', 'start' => 'View topics', 'coming' => 'Coming soon',
        'why_label' => 'BUILT FOR LEARNERS', 'why_title' => 'Learn by understanding, not memorising',
        'why_1_title' => 'Simple explanations', 'why_1_text' => 'Understand what a concept means, why it is used and where you will use it.',
        'why_2_title' => 'Examples with output', 'why_2_text' => 'Read code examples and see the expected output beside the explanation.',
        'why_3_title' => 'Test your knowledge', 'why_3_text' => 'Finish each topic with MCQs and practical coding challenges.',
        'footer_text' => 'A friendly place to learn PHP, one concept at a time.',
        'footer_note' => 'Learning platform preview · More features are being built.',
        'no_results' => 'No matching topics found. Try another search.',
    ],
    'hi' => [
        'brand' => 'PHP लर्निंग हब', 'home' => 'होम', 'courses' => 'कोर्स', 'about' => 'हमारे बारे में',
        'sign_in' => 'स्टूडेंट लॉगिन', 'badge' => 'PHP शून्य से सीखना शुरू करें',
        'hero_title' => 'PHP सीखने का आपका सफर <span>यहाँ से शुरू होता है।</span>',
        'hero_text' => 'सरल समझाइश, कोड उदाहरण, क्विज़ और प्रैक्टिकल अभ्यास के साथ PHP चरण-दर-चरण सीखें। अपनी गति से, किसी भी डिवाइस पर सीखें।',
        'explore' => 'PHP कोर्स देखें', 'how' => 'सीखने का तरीका',
        'stat_modules' => 'लर्निंग मॉड्यूल', 'stat_lessons' => 'प्रस्तावित पाठ', 'stat_free' => 'मुफ़्त शिक्षा',
        'path_label' => 'आपका सीखने का रास्ता', 'path_title' => 'PHP सीखने के लिए ज़रूरी सभी विषय',
        'path_text' => 'मॉड्यूल क्रम से पढ़ें या अपनी पसंद का विषय चुनें।',
        'search' => 'PHP विषय खोजें...', 'start' => 'विषय देखें', 'coming' => 'जल्द आ रहा है',
        'why_label' => 'सीखने वालों के लिए', 'why_title' => 'रटें नहीं, समझकर सीखें',
        'why_1_title' => 'सरल समझाइश', 'why_1_text' => 'जानें कि कॉन्सेप्ट क्या है, इसका उपयोग क्यों और कहाँ होता है।',
        'why_2_title' => 'उदाहरण और आउटपुट', 'why_2_text' => 'कोड उदाहरण पढ़ें और उसका अपेक्षित आउटपुट देखें।',
        'why_3_title' => 'अपनी जानकारी जाँचें', 'why_3_text' => 'हर विषय के बाद MCQ और प्रैक्टिकल कोडिंग अभ्यास करें।',
        'footer_text' => 'PHP सीखने की एक सरल जगह — एक समय में एक कॉन्सेप्ट।',
        'footer_note' => 'लर्निंग प्लेटफॉर्म प्रीव्यू · और सुविधाएँ बनाई जा रही हैं।',
        'no_results' => 'कोई विषय नहीं मिला। दूसरा शब्द खोजें।',
    ],
];

$t = $translations[$lang];

$modules = [
    ['number'=>'01','icon'=>'🚀','en'=>'Introduction to PHP','hi'=>'PHP का परिचय','desc_en'=>'What PHP is, how it works and how to set up your environment.','desc_hi'=>'PHP क्या है, यह कैसे काम करता है और सेटअप कैसे करें।','lessons'=>5],
    ['number'=>'02','icon'=>'🧩','en'=>'PHP Syntax & Variables','hi'=>'PHP सिंटैक्स और वेरिएबल','desc_en'=>'PHP tags, statements, comments, variables and constants.','desc_hi'=>'PHP टैग, स्टेटमेंट, कमेंट, वेरिएबल और कॉन्स्टेंट।','lessons'=>8],
    ['number'=>'03','icon'=>'🔢','en'=>'Data Types & Operators','hi'=>'डेटा टाइप और ऑपरेटर','desc_en'=>'Strings, integers, floats, booleans and operators.','desc_hi'=>'स्ट्रिंग, इंटीजर, फ्लोट, बूलियन और ऑपरेटर।','lessons'=>7],
    ['number'=>'04','icon'=>'🔀','en'=>'Conditional Statements','hi'=>'कंडीशनल स्टेटमेंट','desc_en'=>'Make decisions using if, else, elseif and switch.','desc_hi'=>'if, else, elseif और switch से निर्णय लेना।','lessons'=>6],
    ['number'=>'05','icon'=>'🔁','en'=>'Loops','hi'=>'लूप्स','desc_en'=>'Repeat tasks with while, do-while, for and foreach.','desc_hi'=>'while, do-while, for और foreach से दोहराव।','lessons'=>7],
    ['number'=>'06','icon'=>'📚','en'=>'Arrays','hi'=>'एरे','desc_en'=>'Store and work with indexed, associative and multidimensional arrays.','desc_hi'=>'इंडेक्स्ड, एसोसिएटिव और मल्टीडायमेंशनल एरे।','lessons'=>8],
    ['number'=>'07','icon'=>'⚙️','en'=>'Functions','hi'=>'फंक्शन्स','desc_en'=>'Create functions, pass arguments and return values.','desc_hi'=>'फंक्शन बनाना, आर्ग्युमेंट देना और वैल्यू लौटाना।','lessons'=>9],
    ['number'=>'08','icon'=>'📝','en'=>'Strings','hi'=>'स्ट्रिंग्स','desc_en'=>'Useful string functions, formatting and manipulation.','desc_hi'=>'स्ट्रिंग फंक्शन, फॉर्मेटिंग और बदलाव।','lessons'=>6],
    ['number'=>'09','icon'=>'📨','en'=>'Forms: GET & POST','hi'=>'फॉर्म: GET और POST','desc_en'=>'Collect, validate and process form data.','desc_hi'=>'फॉर्म डेटा लेना, जाँचना और प्रोसेस करना।','lessons'=>8],
    ['number'=>'10','icon'=>'🌐','en'=>'PHP Superglobals','hi'=>'PHP सुपरग्लोबल्स','desc_en'=>'Understand $_GET, $_POST, $_SERVER and more.','desc_hi'=>'$_GET, $_POST, $_SERVER आदि को समझें।','lessons'=>6],
    ['number'=>'11','icon'=>'🧱','en'=>'Include & Require','hi'=>'Include और Require','desc_en'=>'Reuse code and organise multi-file PHP projects.','desc_hi'=>'कोड दोबारा उपयोग करें और प्रोजेक्ट व्यवस्थित करें।','lessons'=>4],
    ['number'=>'12','icon'=>'🍪','en'=>'Sessions & Cookies','hi'=>'सेशन और कुकीज़','desc_en'=>'Store user state and understand session management.','desc_hi'=>'यूज़र की जानकारी और सेशन मैनेजमेंट समझें।','lessons'=>6],
    ['number'=>'13','icon'=>'📁','en'=>'File Handling','hi'=>'फाइल हैंडलिंग','desc_en'=>'Read, write, upload and manage files with PHP.','desc_hi'=>'PHP से फाइल पढ़ना, लिखना, अपलोड और मैनेज करना।','lessons'=>6],
    ['number'=>'14','icon'=>'🗄️','en'=>'MySQL & Database','hi'=>'MySQL और डेटाबेस','desc_en'=>'Connect PHP to MySQL and work with database records.','desc_hi'=>'PHP को MySQL से जोड़ें और रिकॉर्ड पर काम करें।','lessons'=>8],
    ['number'=>'15','icon'=>'➕','en'=>'CRUD Operations','hi'=>'CRUD ऑपरेशन्स','desc_en'=>'Create, read, update and delete database records.','desc_hi'=>'डेटाबेस रिकॉर्ड बनाना, पढ़ना, बदलना और हटाना।','lessons'=>7],
    ['number'=>'16','icon'=>'🏗️','en'=>'Object-Oriented PHP','hi'=>'ऑब्जेक्ट ओरिएंटेड PHP','desc_en'=>'Classes, objects, inheritance and encapsulation.','desc_hi'=>'क्लास, ऑब्जेक्ट, इनहेरिटेंस और इनकैप्सुलेशन।','lessons'=>10],
    ['number'=>'17','icon'=>'🛡️','en'=>'Errors & Exceptions','hi'=>'एरर और एक्सेप्शन','desc_en'=>'Debug code and handle exceptions safely.','desc_hi'=>'कोड की गलतियाँ ढूँढें और एक्सेप्शन संभालें।','lessons'=>5],
    ['number'=>'18','icon'=>'💡','en'=>'PHP Projects','hi'=>'PHP प्रोजेक्ट्स','desc_en'=>'Build practical projects using what you have learned.','desc_hi'=>'सीखी हुई चीज़ों से प्रैक्टिकल प्रोजेक्ट बनाएँ।','lessons'=>5],
];

$pageTitle = $t['brand'] . ' | Learn PHP step by step';
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="hero container">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-dot"></span><?= htmlspecialchars($t['badge']) ?></div>
            <h1><?= $t['hero_title'] ?></h1>
            <p class="hero-description"><?= htmlspecialchars($t['hero_text']) ?></p>
            <div class="hero-actions">
                <a class="button button-primary" href="#modules"><?= htmlspecialchars($t['explore']) ?> <span aria-hidden="true">→</span></a>
                <a class="button button-quiet" href="#how-it-works"><?= htmlspecialchars($t['how']) ?></a>
            </div>
            <div class="hero-proof"><span class="proof-avatars">P<span>H</span><b>+</b></span><span>Clear lessons · Practice · Progress</span></div>
        </div>
        <div class="hero-visual" aria-label="PHP code example illustration">
            <div class="visual-glow"></div>
            <div class="code-window">
                <div class="window-top"><div class="window-dots"><i></i><i></i><i></i></div><span>hello.php</span><span class="window-status">PHP</span></div>
                <div class="code-lines">
                    <div><em>01</em><code><span class="code-purple">&lt;?php</span></code></div>
                    <div><em>02</em><code><span class="code-pink">$student</span> = <span class="code-green">"You"</span>;</code></div>
                    <div><em>03</em><code><span class="code-blue">echo</span> <span class="code-green">"Hello, "</span> . <span class="code-pink">$student</span>;</code></div>
                    <div><em>04</em><code><span class="code-purple">?&gt;</span></code></div>
                </div>
                <div class="code-output"><div><span class="output-dot"></span> OUTPUT</div><strong>Hello, You</strong></div>
            </div>
            <div class="floating-card floating-top"><span>✓</span><div><b>Learn by doing</b><small>One concept at a time</small></div></div>
            <div class="floating-card floating-bottom"><span class="floating-icon">⌘</span><div><b>Practice included</b><small>Quizzes & coding tasks</small></div></div>
        </div>
    </section>

    <section class="stats container" aria-label="Platform highlights">
        <div class="stat"><strong>18</strong><span><?= htmlspecialchars($t['stat_modules']) ?></span></div>
        <div class="stat"><strong>120+</strong><span><?= htmlspecialchars($t['stat_lessons']) ?></span></div>
        <div class="stat"><strong>100%</strong><span><?= htmlspecialchars($t['stat_free']) ?></span></div>
        <div class="stat stat-note"><span class="stat-spark">✦</span><span>Beginner friendly<br>English + हिन्दी</span></div>
    </section>

    <section class="section container" id="modules">
        <div class="section-heading">
            <div><span class="section-kicker"><?= htmlspecialchars($t['path_label']) ?></span><h2><?= htmlspecialchars($t['path_title']) ?></h2><p><?= htmlspecialchars($t['path_text']) ?></p></div>
            <div class="module-count"><strong>18</strong><span>modules</span></div>
        </div>
        <div class="module-toolbar"><label class="search-box"><span>⌕</span><input id="moduleSearch" type="search" placeholder="<?= htmlspecialchars($t['search']) ?>" autocomplete="off"><kbd>⌘ K</kbd></label><span class="toolbar-hint">01 — 18 <span>·</span> PHP roadmap</span></div>
        <div class="module-grid" id="moduleGrid">
            <?php foreach ($modules as $module): ?>
                <?php
                    $moduleName = $lang === 'hi' ? $module['hi'] : $module['en'];
                    $moduleDesc = $lang === 'hi' ? $module['desc_hi'] : $module['desc_en'];
                ?>
                <article class="module-card" data-search="<?= htmlspecialchars(strtolower($module['en'] . ' ' . $module['hi'] . ' ' . $moduleDesc)) ?>">
                    <div class="module-card-top"><span class="module-icon"><?= $module['icon'] ?></span><span class="module-number"><?= $module['number'] ?></span></div>
                    <h3><?= htmlspecialchars($moduleName) ?></h3>
                    <p><?= htmlspecialchars($moduleDesc) ?></p>
                    <div class="module-card-bottom"><span><?= (int)$module['lessons'] ?> lessons</span><span class="module-coming"><?= htmlspecialchars($t['coming']) ?></span></div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="no-results" id="noResults" hidden><?= htmlspecialchars($t['no_results']) ?></p>
    </section>

    <section class="learning-section" id="how-it-works">
        <div class="container">
            <div class="section-heading centered"><div><span class="section-kicker"><?= htmlspecialchars($t['why_label']) ?></span><h2><?= htmlspecialchars($t['why_title']) ?></h2></div></div>
            <div class="feature-grid">
                <article class="feature-card"><span class="feature-icon feature-purple">✳</span><h3><?= htmlspecialchars($t['why_1_title']) ?></h3><p><?= htmlspecialchars($t['why_1_text']) ?></p><span class="feature-number">01</span></article>
                <article class="feature-card"><span class="feature-icon feature-green">{ }</span><h3><?= htmlspecialchars($t['why_2_title']) ?></h3><p><?= htmlspecialchars($t['why_2_text']) ?></p><span class="feature-number">02</span></article>
                <article class="feature-card"><span class="feature-icon feature-orange">✓</span><h3><?= htmlspecialchars($t['why_3_title']) ?></h3><p><?= htmlspecialchars($t['why_3_text']) ?></p><span class="feature-number">03</span></article>
            </div>
        </div>
    </section>

    <section class="bottom-cta container"><div><span class="section-kicker">READY WHEN YOU ARE</span><h2>Small steps. Real skills.</h2><p>Your PHP learning journey starts with one topic.</p></div><a class="button button-primary" href="#modules"><?= htmlspecialchars($t['explore']) ?> <span aria-hidden="true">→</span></a></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
