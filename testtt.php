<?php
date_default_timezone_set('Asia/Phnom_Penh');

$khmerDays = [
    "Sunday"    => "អាទិត្យ",
    "Monday"    => "ច័ន្ទ",
    "Tuesday"   => "អង្គារ",
    "Wednesday" => "ពុធ",
    "Thursday"  => "ព្រហស្បតិ៍",
    "Friday"    => "សុក្រ",
    "Saturday"  => "សៅរ៍"
];

$khmerMonths = [
    "January"   => "មករា",
    "February"  => "កុម្ភៈ",
    "March"     => "មីនា",
    "April"     => "មេសា",
    "May"       => "ឧសភា",
    "June"      => "មិថុនា",
    "July"      => "កក្កដា",
    "August"    => "សីហា",
    "September" => "កញ្ញា",
    "October"   => "តុលា",
    "November"  => "វិច្ឆិកា",
    "December"  => "ធ្នូ"
];

$dayEnglish   = date("l");
$monthEnglish = date("F");
$dayNumber    = toKhmerNumber(date("d"));
$year         = toKhmerNumber(date("Y"));

$dayKhmer   = $khmerDays[$dayEnglish];
$monthKhmer = $khmerMonths[$monthEnglish];

echo "ថ្ងៃ$dayKhmer ទី$dayNumber ខែ$monthKhmer ឆ្នាំ$year";

function toKhmerNumber($number) {
    $english = ['0','1','2','3','4','5','6','7','8','9'];
    $khmer   = ['០','១','២','៣','៤','៥','៦','៧','៨','៩'];
    return str_replace($english, $khmer, $number);
}
