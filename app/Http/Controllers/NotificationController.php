<?php
namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller {
    private function miennes() {
        return Notification::where(fn ($q) => $q->where('user_id', auth()->id())->orWhereNull('user_id'));
    }
    public function index() {
        return view('notifications.index', ['notifications' => $this->miennes()->latest('id')->get()]);
    }
    public function update(string $id) {
        $this->miennes()->findOrFail($id)->update(['is_read' => true]);
        return back();
    }
    public function destroy(string $id) {
        $this->miennes()->findOrFail($id)->delete();
        return back();
    }
}