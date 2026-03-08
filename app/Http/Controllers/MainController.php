<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\User;
use App\Services\Operations;
use Illuminate\Http\Request;


class MainController extends Controller
{

    public function index()
    {
       //load users note
       $id = session('user.id');

       $notes = User::find($id)
                        ->notes()
                        ->whereNull('deleted_at')
                        ->get()
                        ->toArray();

       return view('home',['notes' => $notes]);
    }

    public function newNote()
    {
        return view('new_note');

    }

    public function newNoteSubmit(Request $request){
          $request->validate(
            [
                'text_title' => ['required','min:3','max:200'],
                'text_note' => ['required','min:6','max:3000']
            ],
            [
                'text_title.required' => 'O user name e obrigatorio',
                'text_note.required' => 'Password e obrigatorio',
                'text_title.min'=> 'O titulo deve ter pelo menos  :min de caracteres',
                'text_title.max'=> 'O titulo deve ter no maximo  :max de caracteres',
                'text_note.min'=> 'A nota deve ter pelo menos  :min de caracteres',
                'text_note.max'=> 'A nota deve ter no maximo  :max de caracteres'
            ]
        );

        $id = session('user.id');

        $note = new Note();
        $note->user_id = $id;
        $note->title = $request->text_title;
        $note->text = $request->text_note;
        $note->save();

        return redirect()->route('home');
    }

    public function editNote($id)
    {
      $id = Operations::decrypId($id);

      //load note
      $note = Note::find($id);

      //show edit note view
      return view('edit_note',['note' => $note]);

    }

    public function editNoteSubmit(Request $request){
        $request->validate(
            [
                'text_title' => ['required','min:3','max:200'],
                'text_note' => ['required','min:6','max:3000']
            ],
            [
                'text_title.required' => 'O user name e obrigatorio',
                'text_note.required' => 'Password e obrigatorio',
                'text_title.min'=> 'O titulo deve ter pelo menos  :min de caracteres',
                'text_title.max'=> 'O titulo deve ter no maximo  :max de caracteres',
                'text_note.min'=> 'A nota deve ter pelo menos  :min de caracteres',
                'text_note.max'=> 'A nota deve ter no maximo  :max de caracteres'
            ]
        );

        if($request->note_id == null){
            return redirect()->route('home');
        }

        $note_id = Operations::decrypId($request->note_id);

        $note = Note::find($note_id);

        $note->title = $request->text_title;
        $note->text = $request->text_note;
        $note->save();

        return redirect()->route('home');


    }

    public function deleteNote($id)
    {
       $id = Operations::decrypId($id);

       $note = Note::find($id);

       return view('delete_note',['note' => $note]);
    }

    public function deleteNoteConfirm($id){

        $id = Operations::decrypId($id);

        $note = Note::find($id);

        //1 - Hard delete
        $note->delete();

        return redirect()->route('home');
    }


}
