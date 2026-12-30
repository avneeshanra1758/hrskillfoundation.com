<?php
declare(strict_types=1);

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
$appRoot = str_replace('\\', '/', dirname(__DIR__));
$basePath = '';
if ($docRoot && strpos($appRoot, $docRoot) === 0) {
    $basePath = substr($appRoot, strlen($docRoot));
}

define('APP_ROOT', dirname(__DIR__));
define('BASE_URL', rtrim($protocol . '://' . $host . $basePath, '/'));
define('SITE_NAME', 'H R Skill Foundation');
define('SITE_TAGLINE', 'Skills, Livelihoods and Community Empowerment');

$ORG = [
    'name' => 'H R Skill Foundation',
    'short' => 'HRSF',
    'email' => 'hrskillfoundation@gmail.com',
    'phone' => '9735607793',
    'phone_alt' => '7063806932',
    'phone_display' => '+91 97356 07793',
    'phone_alt_display' => '+91 70638 06932',
    'whatsapp' => '919735607793',
    'address' => 'Silpasamitipara, Dist. Jalpaiguri, West Bengal – 735101',
    'address_full' => 'Shilpa Samiti Para, Ward No. 18, VTC: Jalpaiguri, P.O. Jalpaiguri, Dist. Jalpaiguri, West Bengal – 735101',
    'city' => 'Jalpaiguri',
    'state' => 'West Bengal',
    'pincode' => '735101',
    'chairman' => 'Hariom Prasad',
    'chairman_role' => 'Chairman',
    'geo' => 'West Bengal and Assam',
];

$NAV_CURRENT = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');

$PROGRAMS = [
    'skill-development' => [
        'title' => 'Skill Development Training',
        'nav' => 'Skill Development',
        'meta' => 'Vocational and skill development training for youth and women by H R Skill Foundation in Jalpaiguri, West Bengal and Assam.',
        'hero' => 'assets/img/skill-training.jpg',
        'image' => 'assets/img/skill-training.jpg',
        'gallery' => ['assets/img/skill-training.jpg', 'assets/img/women-sewing.jpg', 'assets/img/tourism-students.jpg', 'assets/img/dlc-training.jpg'],
        'icon' => 'graduation',
        'summary' => 'Practical vocational training that builds employability, confidence and entrepreneurial skills among youth and women.',
        'body' => [
            'H R Skill Foundation conducts Skill Development Training Programmes to empower individuals, especially women and youth, to become self-reliant and confident. Sessions combine technical expertise with soft skills, confidence-building and entrepreneurial spirit.',
            'Training is designed around real livelihood pathways — from vocational trades and digital literacy to hospitality, food processing and enterprise development — so participants leave with hands-on experience and a clearer route to work or self-employment.',
        ],
        'highlights' => ['Vocational trades & digital literacy (DLC)', 'Soft skills, confidence and career guidance', 'Entrepreneurship Development Programmes (EDP)', 'Industry-oriented tourism & hospitality skilling'],
    ],
    'women-empowerment' => [
        'title' => 'Women Empowerment',
        'nav' => 'Women Empowerment',
        'meta' => 'Women empowerment, vocational training and CSR skill programmes by H R Skill Foundation for economically weaker communities.',
        'hero' => 'assets/img/women-sewing.jpg',
        'image' => 'assets/img/csr-women-1.jpg',
        'gallery' => ['assets/img/women-sewing.jpg', 'assets/img/csr-women-1.jpg', 'assets/img/csr-women-2.jpg', 'assets/img/women-edp.jpg'],
        'icon' => 'users',
        'summary' => 'Vocational training, rights awareness and livelihood support that help women become financially independent.',
        'body' => [
            'Our Women Empowerment Programs create equal opportunities and uplift the status of women in society. We focus on enhancing skills, building confidence and providing platforms for women to become self-reliant.',
            'Programmes include vocational training, health and rights awareness, CSR skill development, AIDC EDP & DLC training, and food-processing enterprise support for SHG members — enabling employment, self-employment and greater workforce participation.',
        ],
        'highlights' => ['CSR training for women & livelihoods', 'EDP and DLC programmes', 'SHG seed-capital food processing', 'Health, rights and capacity-building workshops'],
    ],
    'education' => [
        'title' => 'Education & Literacy',
        'nav' => 'Education',
        'meta' => 'Educational support, literacy and student counselling programmes by H R Skill Foundation for underprivileged children.',
        'hero' => 'assets/img/education-children.jpg',
        'image' => 'assets/img/school-girls.jpg',
        'gallery' => ['assets/img/education-children.jpg', 'assets/img/school-girls.jpg', 'assets/img/happy-children.jpg', 'assets/img/community-learning.jpg'],
        'icon' => 'book',
        'summary' => 'Study materials, mentoring and career guidance so every child can learn with confidence.',
        'body' => [
            'Our Educational Support Program extends learning opportunities to underprivileged children through study materials, guidance and mentoring. Interactive learning helps children overcome academic challenges and stay motivated.',
            'The Education Awareness and Student Support Programme also helps students understand scholarships, skill pathways and career choices — especially those from underserved backgrounds.',
        ],
        'highlights' => ['Study materials and mentoring', 'Interactive community learning', 'Scholarship & career counselling', 'Literacy for children and adults'],
    ],
    'healthcare' => [
        'title' => 'Healthcare & Health Camps',
        'nav' => 'Healthcare',
        'meta' => 'Free health camps, preventive healthcare and community medical support by H R Skill Foundation in West Bengal and Assam.',
        'hero' => 'assets/img/health-camp.jpg',
        'image' => 'assets/img/health-camp.jpg',
        'gallery' => ['assets/img/health-camp.jpg'],
        'icon' => 'heart',
        'summary' => 'Free medical check-ups, medicines and health awareness for communities with limited access to care.',
        'body' => [
            'Health Camp Programs bring qualified doctors, healthcare professionals and volunteers to underprivileged communities. Camps offer free check-ups, consultations, basic treatment and medicines, with referrals for further care.',
            'We also run Health Awareness Camps on nutrition, hygiene and preventive care so families can detect issues early and live healthier lives.',
        ],
        'highlights' => ['Free health check-up camps', 'Medicine distribution', 'Preventive healthcare awareness', 'Family planning & reproductive health'],
    ],
    'environment' => [
        'title' => 'Environment Conservation',
        'nav' => 'Environment',
        'meta' => 'Tree plantation drives, cleanliness campaigns and environmental awareness by H R Skill Foundation.',
        'hero' => 'assets/img/tree-plantation.jpg',
        'image' => 'assets/img/sapling.jpg',
        'gallery' => ['assets/img/tree-plantation.jpg', 'assets/img/plantation-women.jpg', 'assets/img/sapling.jpg'],
        'icon' => 'leaf',
        'summary' => 'Tree plantation, cleanliness drives and eco-awareness that put communities at the centre of conservation.',
        'body' => [
            'Through tree plantation drives, cleanliness campaigns and awareness workshops, we work for a greener, cleaner environment. Volunteers engage schools, youth groups and residents to reduce pollution and conserve natural resources.',
            'Our Tree Plantation and Environmental Conservation Awareness Campaign encourages people — especially youth — to care for planted trees and adopt eco-friendly daily habits.',
        ],
        'highlights' => ['Community tree plantation', 'Cleanliness campaigns', 'School and youth eco-clubs', 'Water, sanitation and hygiene (WASH)'],
    ],
    'child-welfare' => [
        'title' => 'Child Welfare',
        'nav' => 'Child Welfare',
        'meta' => 'Child welfare, nutrition, education and life-skills programmes by H R Skill Foundation.',
        'hero' => 'assets/img/happy-children.jpg',
        'image' => 'assets/img/happy-children.jpg',
        'gallery' => ['assets/img/happy-children.jpg', 'assets/img/education-children.jpg', 'assets/img/community-learning.jpg'],
        'icon' => 'smile',
        'summary' => 'Education, nutrition, health awareness and a safe environment for children from underserved families.',
        'body' => [
            'Child Welfare Programs ensure that every child, especially from underprivileged backgrounds, receives care, support and opportunity. We combine educational assistance, health awareness, nutritional support and recreation.',
            'Special attention is given to values, life skills and creative abilities so children grow into confident, responsible individuals, protected from neglect.',
        ],
        'highlights' => ['Educational assistance', 'Nutrition and health awareness', 'Life skills and recreation', 'Safe, encouraging spaces'],
    ],
    'elderly-care' => [
        'title' => 'Elderly Care',
        'nav' => 'Elderly Care',
        'meta' => 'Elderly care support, health check-ups and companionship programmes by H R Skill Foundation.',
        'hero' => 'assets/img/elderly-care.jpg',
        'image' => 'assets/img/elderly-care.jpg',
        'gallery' => ['assets/img/elderly-care.jpg'],
        'icon' => 'home',
        'summary' => 'Dignity, health support and companionship for senior citizens who need care.',
        'body' => [
            'Elderly Care Support Programs provide comfort, dignity and assistance to senior citizens. Initiatives include regular health check-ups, distribution of essential items, emotional counselling and social activities.',
            'We work to reduce isolation and help elders live with confidence and self-respect — valuing their wisdom and contribution to the community.',
        ],
        'highlights' => ['Health check-ups for seniors', 'Essential-item support', 'Counselling and companionship', 'Old-age care outreach'],
    ],
    'community-development' => [
        'title' => 'Community Development',
        'nav' => 'Community Development',
        'meta' => 'Grassroots community development, livelihood and rural outreach by H R Skill Foundation in Jalpaiguri and Assam.',
        'hero' => 'assets/img/community-learning.jpg',
        'image' => 'assets/img/community-learning.jpg',
        'gallery' => ['assets/img/community-learning.jpg', 'assets/img/food-processing-1.jpg', 'assets/img/dlc-training.jpg'],
        'icon' => 'globe',
        'summary' => 'Grassroots programmes that improve education, healthcare, livelihoods and social awareness together.',
        'body' => [
            'Community Development Programs uplift underprivileged sections at the grassroots. We organise health camps, vocational training, awareness drives and capacity-building workshops.',
            'Work is community-led: we coordinate with Panchayati Raj Institutions, CBOs, social activists and local leaders so change is owned by the people it serves.',
        ],
        'highlights' => ['Village-level outreach', 'Livelihood & SHG support', 'Coordination with PRIs and CBOs', 'Rural infrastructure awareness'],
    ],
    'road-safety' => [
        'title' => 'Road Safety Awareness',
        'nav' => 'Road Safety',
        'meta' => 'Road safety awareness programmes, traffic-rule education and community campaigns by H R Skill Foundation.',
        'hero' => 'assets/img/road-safety.jpg',
        'image' => 'assets/img/road-safety.jpg',
        'gallery' => ['assets/img/road-safety.jpg'],
        'icon' => 'shield',
        'summary' => 'Traffic-rule education, helmet and seat-belt campaigns, and community drives that save lives.',
        'body' => [
            'Road Safety Awareness Programs educate citizens on safe and responsible driving — helmets and seat belts, avoiding mobile use, overspeeding and drunk driving.',
            'Interactive sessions, street outreach, poster campaigns and workshops with school children, youth and community members help build a culture of safety on the roads.',
        ],
        'highlights' => ['Traffic-rule education', 'Helmet & seat-belt campaigns', 'School and youth outreach', 'Street awareness drives'],
    ],
];

$ACTIVITIES_2026 = [
    ['title' => 'CSR Training for Women Empowerment & Skill Development', 'img' => 'assets/img/csr-women-1.jpg', 'place' => 'Jajikona, Assam', 'year' => '2026'],
    ['title' => 'Dibrugarh District DLC Training — Borbarua Block', 'img' => 'assets/img/dlc-training.jpg', 'place' => 'Bor Baruah, Assam', 'year' => '2026'],
    ['title' => 'Ministry of Tourism EduTech Training & Skill Development', 'img' => 'assets/img/tourism-students.jpg', 'place' => 'Tourism & Hospitality', 'year' => '2026'],
    ['title' => 'AIDC EDP & DLC Training Programme for Women', 'img' => 'assets/img/women-edp.jpg', 'place' => 'Teloibari Nepali, Assam', 'year' => '2026'],
    ['title' => 'Food Processing EDP for Seed Capital SHG Beneficiaries', 'img' => 'assets/img/food-processing-1.jpg', 'place' => 'Dhemaji, Assam', 'year' => '2026'],
    ['title' => 'Education Awareness and Student Support Programme', 'img' => 'assets/img/school-girls.jpg', 'place' => 'West Bengal & Assam', 'year' => '2026'],
    ['title' => 'Health Awareness and Free Health Check-up Camp', 'img' => 'assets/img/health-camp.jpg', 'place' => 'Community outreach', 'year' => '2026'],
    ['title' => 'Tree Plantation and Environmental Conservation Campaign', 'img' => 'assets/img/tree-plantation.jpg', 'place' => 'Community outreach', 'year' => '2026'],
    ['title' => 'National Celebrations and Patriotism Awareness', 'img' => 'assets/img/hero-patriotism.jpg', 'place' => 'Community outreach', 'year' => '2026'],
];

$ACTIVITIES_2025 = [
    ['title' => 'Educational Support Program', 'img' => 'assets/img/education-children.jpg', 'place' => 'Jalpaiguri region', 'year' => '2025'],
    ['title' => 'Women Empowerment — Vocational Training', 'img' => 'assets/img/women-sewing.jpg', 'place' => 'Skill centre', 'year' => '2025'],
    ['title' => 'Health Camps Programme', 'img' => 'assets/img/health-camp.jpg', 'place' => 'Community health camp', 'year' => '2025'],
    ['title' => 'Environment Protection Programmes', 'img' => 'assets/img/plantation-women.jpg', 'place' => 'Field plantation', 'year' => '2025'],
    ['title' => 'Skill Development Training Programmes', 'img' => 'assets/img/skill-training.jpg', 'place' => 'Training centre', 'year' => '2025'],
    ['title' => 'Elderly Care Support Programmes', 'img' => 'assets/img/elderly-care.jpg', 'place' => 'Community outreach', 'year' => '2025'],
    ['title' => 'Child Welfare Programmes', 'img' => 'assets/img/happy-children.jpg', 'place' => 'Community outreach', 'year' => '2025'],
    ['title' => 'Road Safety Awareness Programmes', 'img' => 'assets/img/road-safety.jpg', 'place' => 'Public outreach', 'year' => '2025'],
    ['title' => 'Community Development Programmes', 'img' => 'assets/img/community-learning.jpg', 'place' => 'Grassroots centres', 'year' => '2025'],
];

$THEMATIC = [
    'Health Care', 'Family Planning and Reproductive Health', 'Literacy and Education',
    'Vocational and Skill Development Training', 'Livelihood Enhancement', 'Animal Welfare',
    'Advocacy and Human Rights', 'Legal Aid and Support Services', 'Water, Sanitation and Hygiene',
    'Environment Conservation', 'Old Age Home and Elderly Care', 'Distribution Programs',
    'Handicraft Development Programs', 'Drug De-Addiction and Awareness', 'Tree Plantation Drives',
    'Road Safety Awareness', 'Handicapped Welfare', 'Life Skills Training',
];

$FOCUS_AREAS = [
    ['title' => 'Education and Literacy', 'text' => 'Making education accessible so every child and adult can dream bigger.'],
    ['title' => 'Healthcare', 'text' => 'Affordable, accessible healthcare services for healthier lives.'],
    ['title' => 'Livelihood Enhancement', 'text' => 'Helping families build sustainable sources of income.'],
    ['title' => 'Entrepreneurship Promotion', 'text' => 'Encouraging people to start ventures with practical enterprise skills.'],
    ['title' => 'Employment Creation', 'text' => 'Meaningful work opportunities, especially for marginalized populations.'],
    ['title' => 'Environmental Conservation', 'text' => 'Protecting natural resources and promoting eco-friendly practices.'],
    ['title' => 'Agriculture Development', 'text' => 'Supporting farmers to strengthen food security and growth.'],
    ['title' => 'Women and Youth Development', 'text' => 'Empowering women and young people to lead change in their communities.'],
    ['title' => 'Rural Infrastructure', 'text' => 'Improving essential village infrastructure for better living standards.'],
];

function url_for(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path === '' ? '/' : '/' . $path);
}

function asset(string $path): string
{
    return url_for(ltrim($path, '/'));
}

function is_active(string $file): bool
{
    global $NAV_CURRENT;
    return $NAV_CURRENT === $file;
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function page_init(array $meta): void
{
    global $PAGE;
    $PAGE = array_merge([
        'title' => SITE_NAME,
        'description' => 'H R Skill Foundation is a Jalpaiguri-based organisation working on skill development, education, healthcare, women empowerment and community livelihoods in West Bengal and Assam.',
        'image' => asset('assets/img/hero-patriotism.jpg'),
        'canonical' => '',
    ], $meta);
    if ($PAGE['canonical'] === '') {
        $PAGE['canonical'] = url_for(basename($_SERVER['SCRIPT_NAME'] ?? ''));
        if (($PAGE['canonical'] === url_for('index.php'))) {
            $PAGE['canonical'] = url_for();
        }
    }
}
