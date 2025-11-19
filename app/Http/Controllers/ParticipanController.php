<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Draw;

class ParticipanController extends Controller
{
    public function index()
    {
        return view('gacha');
    }

    public function list()
    {
        return response()->json(Participant::orderBy('created_at')->get());
    }

    public function add(Request $request)
    {
        // Paksa Laravel membaca JSON dari Apps Script
        $request->merge(json_decode($request->getContent(), true));

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'wish' => 'nullable|string'
        ]);

        $p = Participant::create($data);

        return response()->json(['ok' => true, 'participant' => $p]);
    }

    public function pickRandom(Request $request)
    {
        // pick among not-picked participants (so each participant only wins once)
        $p = Participant::where('picked', false)->inRandomOrder()->first();
        if (!$p) return response()->json(['error' => 'No participants left'], 400);

        // mark picked and log
        $p->picked = true;
        $p->save();

        Draw::create(['participant_id' => $p->id]);

        return response()->json(['winner' => $p]);
    }
}