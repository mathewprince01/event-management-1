<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Events\TicketPurchaseEvent;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\TicketInventory;
use App\Models\TicketPurchase;
use App\Models\User;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{

    public function index(){
        $purchases = TicketPurchase::with(['events', 'attendee'])->get();
        return view('purchase.list', compact('purchases'));
    }
    public function create(){
        $events = Event::with('inventory')->get();
        return view('purchase.create',compact('events'));
    }
    public function store(HttpRequest $request){
        // $user = Auth::user();
        // if($user->role == 'Attendee'){
        //     $attendee = Attendee::where('user_id')->first();
        // }

        $user = User::find($request->user_id);
        dd($user);
            if(!$user){
        return "User not found";
    }

    if($user->role == 'Attendee'){
        $attendee = Attendee::where('user_id', $user->id)->first();
        return $attendee;
    }

    return "Not an attendee";
        $validData = $request->validate([
            'event_id' => 'required',
            'ticket_type' => 'required',
            'quantity' => 'required'
        ]);
        $inventory = TicketInventory::find($validData['ticket_type']);
        $ticket_type = $inventory->ticket_type_name;
        // $available_quantity = $inventory->available_quantity - $validData['quantity'];
        $total_price = $validData['quantity'] * $inventory->price;

        $purchase = TicketPurchase::create([
            'attendee_id' => $attendee->id,
            'event_id' => $validData['event_id'],
            'ticket_type' => $ticket_type,
            'quantity' => $validData['quantity'],
            'total_price' => $total_price
        ]);
        $inventory->available_quantity -= $validData['quantity'];
        $inventory->save();
        event(new TicketPurchaseEvent($purchase));
        return redirect()->route('purchaseIndex')->with('success', 'Ticket Purchased Successfully!');
    }

    public function getTicketType(Request $request, TicketInventory $inventory){
        $inventories = TicketInventory::where('event_id', $request->event_id)->get();
        $options = "<option value=''>--select--</option>";

        foreach($inventories as $inventory){
            $selected = ($request->ticket_type_id == $inventory->id) ? 'selected' : '';
            $options .= "<option value='{$inventory->id}' {$selected}>{$inventory->ticket_type_name}</option>";
        }
        return $options;
    }
    public function getQuantity(Request $request){
        $inventory = TicketInventory::where('id', $request->ticket_id)->first();
        $quantity = "<div> Available Tickets: {$inventory->available_quantity}</div>";
        return response()->json(['quantity' => $quantity , 'max' => $inventory->available_quantity]);

    }
}
