<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Event;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function store(RegistrationRequest $request, Event $event)
    {
        // Neveřejné nebo proběhlé akce se tváří, že neexistují.
        abort_unless($event->isPublicUpcoming(), 404);

        try {
            $registered = DB::transaction(function () use ($request, $event) {
                // Zámek řádku akce brání překročení kapacity při souběžných registracích.
                $locked = Event::whereKey($event->id)->lockForUpdate()->firstOrFail();

                if ($locked->registrations()->count() >= $locked->capacity) {
                    return false;
                }

                $locked->registrations()->create([
                    'name' => $request->validated('name'),
                    'email' => $request->validated('email'),
                    'registered_at' => now(),
                ]);

                return true;
            });
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors(['email' => 'Tento e-mail je již na akci zaregistrován.']);
        }

        if (! $registered) {
            return back()->withInput()->withErrors(['registration' => 'Registrace je uzavřena, kapacita akce je naplněna.']);
        }

        return redirect()->route('events.show', $event)->with('status', 'Registrace proběhla úspěšně. Děkujeme!');
    }
}
