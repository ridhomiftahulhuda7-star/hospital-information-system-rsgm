<?php
declare(strict_types=1);
namespace App\Enums;
enum AdmissionStatus:string { case Admitted='admitted'; case Discharged='discharged'; case Cancelled='cancelled'; }
