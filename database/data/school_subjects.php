<?php

// Reference catalogue from the supplied PDF. These are options, not a guarantee
// that every school offers every subject. A null stream applies across streams.
$subjects = fn (string $names) => explode('|', $names);

$catalogue = [
    'CBSE' => [
        [1, 2, null, $subjects('English|Hindi|Regional Language|Mathematics|Art Education|Health & Physical Education|General Knowledge|Value Education')],
        [3, 5, null, $subjects('English|Hindi|Second Language|Mathematics|Environmental Studies (EVS)|Art Education|Physical Education|Computer Science|General Knowledge')],
        [6, 8, null, $subjects('English|Hindi|Second Language|Sanskrit|French|German|Regional Language|Mathematics|Science|Social Science|Art Education|Physical Education|Computer Science|Work Education|Coding & Computational Thinking|Artificial Intelligence|Information Technology|Data Science|Design Thinking|Handicrafts|Agriculture|Health Care|Tourism|Retail')],
        [9, 10, null, $subjects('English|Hindi|Second Language|Mathematics|Science|Social Science|Art Education|Health & Physical Education|Work Education|Information Technology|Artificial Intelligence|Retail|Security|Automotive|Introduction to Financial Markets|Introduction to Tourism|Beauty & Wellness|Agriculture|Food Production|Front Office Operations|Health Care|Banking & Insurance|Marketing & Sales|Apparel|Multimedia|Multi-Skill Foundation Course|Physical Activity Trainer|Data Science')],
        [10, 10, null, $subjects('Mathematics (Basic)')],
        [11, 12, null, $subjects('English|Artificial Intelligence|Data Science|Multimedia & Web Technology|Fashion Studies|Design|Textile Design|Retail|Tourism|Banking|Health Care|Automotive|Electronics & Hardware|Agriculture|Cyber Security|Financial Markets Management|Web Application Development|Yoga|Physical Activity Trainer|Food Production|Beauty & Wellness')],
        [11, 12, 'Science', $subjects('Physics|Chemistry|Mathematics|Biology|Computer Science|Informatics Practices|Physical Education|Biotechnology|Psychology|Engineering Graphics')],
        [11, 12, 'Commerce', $subjects('Accountancy|Business Studies|Economics|Mathematics|Applied Mathematics|Informatics Practices|Computer Science|Entrepreneurship|Physical Education')],
        [11, 12, 'Arts', $subjects('History|Geography|Political Science|Economics|Psychology|Sociology|Legal Studies|Home Science|Fine Arts|Mathematics|Hindi|Sanskrit|Indian or Foreign Language|Physical Education')],
        [11, 12, 'Vocational', $subjects('Retail|Tourism|Banking|Health Care|Automotive|Electronics & Hardware|Agriculture|Cyber Security|Financial Markets Management|Web Application Development|Yoga|Physical Activity Trainer|Food Production|Beauty & Wellness')],
    ],
    'State Board' => [
        [1, 2, null, $subjects('State / Regional Language|English|Mathematics|Environmental Studies|Art & Craft|Physical Education|Moral Science|Value Education')],
        [3, 5, null, $subjects('State / Regional Language|English|Hindi|Mathematics|Environmental Studies|Art|Physical Education|Work Experience')],
        [6, 8, null, $subjects('State / Regional Language|English|Hindi|Third Language|Mathematics|General Science|Social Science|Art|Physical Education|Work Education|Computer Education')],
        [9, 10, null, $subjects('State / Regional Language|English|Hindi|Sanskrit|Third Language|Mathematics|Science & Technology|Social Sciences|Physical Education|Art|Computer Education|Work Education|Agriculture|Craft|Home Science|Information Technology|Retail|Automotive|IT-ITeS|Health Care|Electronics|Tourism|Security')],
        [6, 8, null, $subjects('Agriculture|Craft|Home Science|Information Technology|Retail|Automotive|IT-ITeS|Health Care|Electronics|Tourism|Security')],
        [11, 12, null, $subjects('English|State / Regional Language|Second Language')],
        [11, 12, 'Science', $subjects('Physics|Chemistry|Mathematics|Biology|Computer Science|Electronics|Statistics')],
        [11, 12, 'Commerce', $subjects('Accountancy|Business Studies|Organisation of Commerce & Management|Economics|Mathematics|Statistics|Secretarial Practice')],
        [11, 12, 'Arts', $subjects('History|Geography|Political Science|Economics|Sociology|Psychology|Philosophy|Logic|Home Science|Fine Arts|Music')],
        [11, 12, 'Vocational', $subjects('Electrical Technology|Mechanical Technology|Civil Technology|Electronics|Automobile Technology|Crop Science|Animal Husbandry|Dairy|Fisheries|Horticulture|Medical Lab Technology|Nursing Aide|Information Technology|Computer Technique|Banking|Accounting|Office Management|Marketing|Home Science|Hospitality|Textile & Apparel|Electronics & Hardware')],
    ],
    'ICSE / ISC' => [
        [1, 2, null, $subjects('English|Second Language|Hindi|Regional Language|Mathematics|Environmental Studies|General Science|Social Studies|Art|Music|Physical Education|Computer Studies|Moral Science')],
        [3, 5, null, $subjects('English|Hindi|Second Language|Mathematics|Science|Social Studies|Computer Studies|Art|Music|Physical Education|Moral Science|General Knowledge')],
        [6, 8, null, $subjects('English Language & Literature|Second Language|Third Language|Mathematics|Physics|Chemistry|Biology|General Science|History & Civics|Geography|Computer Applications|Art|Physical Education|Music')],
        [9, 10, null, $subjects('English Language & Literature|Second Language|History, Civics & Geography|Mathematics|Science|Environmental Applications|Computer Applications|Economic Applications|Commercial Applications|Art|Performing Arts|Home Science|Cookery|Fashion Designing|Physical Education|Yoga|Environmental Science|Technical Drawing Applications|Modern Foreign Language|Classical Language|Mass Media & Communication')],
        [11, 12, null, $subjects('English')],
        [11, 12, 'Science', $subjects('Physics|Chemistry|Mathematics|Biology|Computer Science|Biotechnology|Environmental Science|Electricity & Electronics|Geometrical & Mechanical Drawing|Physical Education|Psychology')],
        [11, 12, 'Commerce', $subjects('Commerce|Accounts|Business Studies|Economics|Mathematics|Computer Science|Legal Studies|Physical Education|Statistics (Applied)|Home Science')],
        [11, 12, 'Arts', $subjects('History|Geography|Political Science|Economics|Sociology|Psychology|Philosophy|Legal Studies|Mathematics|Home Science|Art|Fashion Designing|Mass Media & Communication|Indian or Foreign Language')],
        [11, 12, 'Vocational', $subjects('Information Technology|Hospitality|Retail')],
    ],
    'IGCSE / AS / A Level' => [
        [1, 5, null, $subjects('English|Mathematics|Science|Global Perspectives|ICT & Computing|Art & Design|Music|Physical Education|Hindi|French|Spanish|Additional Language')],
        [6, 8, null, $subjects('English|Mathematics|Science|Physics|Chemistry|Biology|Global Perspectives|Computing / Digital Literacy|Humanities|History|Geography|Art & Design|Music|Physical Education|Additional Language')],
        [9, 10, null, $subjects('English First Language|English as a Second Language|Hindi|French|Spanish|German|Mandarin|Literature in English|Mathematics|Additional Mathematics|Physics|Chemistry|Biology|Combined Sciences|Co-ordinated Sciences|Environmental Management|Marine Science|Agriculture|History|Geography|Economics|Business Studies|Accounting|Sociology|Global Perspectives|Enterprise|Development Studies|Religious Studies|Art & Design|Music|Drama|Physical Education|Computer Science|Information & Communication Technology|Design & Technology|Food & Nutrition|Travel & Tourism|Engineering')],
        [11, 12, null, $subjects('Mathematics|Further Mathematics|Physics|Chemistry|Biology|Computer Science|Information Technology|Economics|Business|Accounting|Psychology|Sociology|Law|Geography|History|English Literature|Art & Design|Media Studies|Marine Science|Environmental Management|Thinking Skills|Global Perspectives & Research|Languages|Design & Technology|Travel & Tourism')],
    ],
];

// Shared optional subject choices used by mentor profiles and student requests.
// These catalogue options do not imply that every school offers each subject.
foreach ($catalogue as $board => &$bands) {
    $bands[] = [1, 12, null, $subjects('Hindi|Marathi')];
    $bands[] = [6, 10, null, $subjects('Sanskrit|French|Financial Literacy|SST')];
    $bands[] = [11, 12, null, $subjects('Sanskrit|French|Financial Literacy')];
}
unset($bands);

// Competitive exam preparation options are available for any class level and
// board, since students may request foundation or entrance preparation early.
foreach ($catalogue as &$bands) {
    $bands[] = [1, 12, null, $subjects('NEET Biology|NEET Physics|NEET Chemistry|JEE Main Physics|JEE Main Chemistry|JEE Main Mathematics|JEE Advanced Physics|JEE Advanced Chemistry|JEE Advanced Mathematics|BITSAT Physics|BITSAT Chemistry|BITSAT Mathematics|SAT Mathematics|SAT Reading & Writing')];
}
unset($bands);

return $catalogue;
