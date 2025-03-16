<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageAnswerRequest;
use App\Jobs\ContactMessageAnswerMailJob;
use App\Mail\ContactMessageAnswerMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
	/**
	 * Afficher la liste des messages.
	 */
	public function index(): View
	{
		return view('messages.index')->with("messages", ContactMessage::query()->latest()->paginate(10));
	}

	/**
	 * Afficher un message en détail.
	 */
	public function show(ContactMessage $contactMessage): View
	{
		return view('messages.show', compact('contactMessage'));
	}

	/**
	 * Marquer un message comme traité.
	 */
	public function markAsProcessed(ContactMessage $contactMessage): RedirectResponse
	{
		$contactMessage->update([
			'updated_at' => now(),
			'admin_id' => auth()->id()
		]);

		return to_route('messages.index')->with('success', __('Le message a été marqué comme traité.'));
	}

	public function process(ContactMessageAnswerRequest $request, ContactMessage $contactMessage): RedirectResponse
	{
		$contactMessage->update([
			'answer' => $request->input("answer"),
			'answer_subject' => $request->input("answer_subject"),
			'admin_id' => auth()->id()
		]);

		ContactMessageAnswerMailJob::dispatch($contactMessage, $request->input('answer'), $request->input('answer_subject'));

		return back()->with('success', __('Le message a été marqué comme traité, votre message est en expédition.'));
	}
}
