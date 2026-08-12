<?php
declare(strict_types=1);
namespace App\Enums;
enum VisitStatus:string { case Registered='registered'; case Waiting='waiting'; case InService='in_service'; case Completed='completed'; case Cancelled='cancelled'; }
