<?php
declare(strict_types=1);

namespace App;

require __DIR__ . '/vendor/autoload.php';

use App\Parser\Parser;
use Carbon\Carbon;


$tomorrow = Carbon::tomorrow();

echo $tomorrow->diffForHumans()  . '<br>';

echo Carbon::now()  . '<br>';


$parse_result = Parser::parse();

echo $parse_result[0] . ' ' . $parse_result[1] . ' ' . $parse_result[2]  . '<br>';

//try
//{
//    echo calculate_shipping("standard", 10);
//}
//catch (\InvalidArgumentException $exception)
//{
//    echo $exception->getMessage();
//}