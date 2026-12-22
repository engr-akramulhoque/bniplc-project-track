<?php
namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Models\NotificationPreference;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationCenterController extends Controller
{
    public function index(Request $request): View
    {
        $notifications=$request->user()->notifications()->latest()->paginate(20);
        return view('notifications.index',['notifications'=>$notifications,'unreadCount'=>$request->user()->unreadNotifications()->count()]);
    }
    public function read(Request $request,string $id): RedirectResponse
    {
        $notification=$request->user()->notifications()->whereKey($id)->firstOrFail();
        $notification->markAsRead();
        $url=$notification->data['url'] ?? route('notifications.index');
        return redirect()->to($url);
    }
    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at'=>now()]);
        return back()->with('status','All notifications marked as read.');
    }
    public function preferences(Request $request): View
    {
        $preference=NotificationPreference::firstOrCreate(['user_id'=>$request->user()->id]);
        return view('notifications.preferences',compact('preference'));
    }
    public function updatePreferences(Request $request): RedirectResponse
    {
        $data=$request->validate(['email_enabled'=>'sometimes|boolean','in_app_enabled'=>'sometimes|boolean']);
        NotificationPreference::updateOrCreate(['user_id'=>$request->user()->id],['email_enabled'=>(bool)($data['email_enabled']??false),'in_app_enabled'=>(bool)($data['in_app_enabled']??false)]);
        return back()->with('status','Notification preferences updated.');
    }
}
