<?php
declare(strict_types=1);namespace App\Http\Controllers;use App\Models\AuditLog;use Illuminate\Http\Request;use Illuminate\View\View;final class AuditLogController extends Controller{public function index(Request $r):View{return view('audit.index',['items'=>AuditLog::with('auditable')->when($r->event,fn($q,$v)=>$q->where('event',$v))->latest()->paginate(30)->withQueryString()]);}}
