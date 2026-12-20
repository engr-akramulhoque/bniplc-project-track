<?php
namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Models\NotificationEmailLog;
use App\Models\NotificationSetting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class NotificationAdminController extends Controller
{
    public function settings(Request $request): View
    {
        abort_unless($request->user()->can('notifications.manage'),403);
        $settings=NotificationSetting::current();
        return view('admin.notifications.settings',compact('settings'));
    }
    public function updateSettings(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('notifications.manage'),403);
        $data=$request->validate([
            'events'=>'nullable|array','events.*'=>'boolean',
            'director_emails'=>'nullable|string|max:5000','cc_emails'=>'nullable|string|max:5000',
        ]);
        $parse=function(?string $value): array {
            $emails=preg_split('/[;,\s]+/',trim((string)$value),-1,PREG_SPLIT_NO_EMPTY) ?: [];
            foreach($emails as $email) Validator::make(['email'=>$email],['email'=>'required|email:rfc'])->validate();
            return array_values(array_unique($emails));
        };
        $settings=NotificationSetting::current();
        $settings->update(['event_settings'=>array_replace(['updates'=>true,'feedback'=>true,'deadlines'=>true,'extensions'=>true],$data['events']??[]),'director_emails'=>$parse($data['director_emails']??''),'cc_emails'=>$parse($data['cc_emails']??'')]);
        return back()->with('status','Notification routing settings saved.');
    }
    public function logs(Request $request): View
    {
        abort_unless($request->user()->can('notifications.manage'),403);
        $query=NotificationEmailLog::query()->with('user')
            ->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))
            ->when($request->filled('q'),fn($q)=>$q->where('recipient_email','like','%'.$request->q.'%'));
        return view('admin.notifications.logs',['logs'=>$query->latest()->paginate(25)->withQueryString(),'counts'=>NotificationEmailLog::query()->selectRaw("status, count(*) as total")->groupBy('status')->pluck('total','status')]);
    }
}
