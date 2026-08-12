<?php
declare(strict_types=1);
namespace App\Enums;
enum BedStatus:string { case Available='available'; case Reserved='reserved'; case Occupied='occupied'; case Cleaning='cleaning'; case Maintenance='maintenance'; case Inactive='inactive'; }
