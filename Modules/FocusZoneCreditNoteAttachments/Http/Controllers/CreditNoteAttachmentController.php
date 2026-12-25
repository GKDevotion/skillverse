<?php
namespace Modules\FocusZoneCreditNoteAttachments\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\FocusZoneSupplierCreditNotes\Models\SupplierCreditNote;
use Modules\FocusZoneCreditNoteAttachments\Models\CreditNoteAttachment;
class CreditNoteAttachmentController extends Controller {
 public function index(SupplierCreditNote $creditNote) {
  abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
  $attachments=CreditNoteAttachment::where('user_id',auth()->id())->where('credit_note_id',$creditNote->id)->latest()->get();
  return view('focuszonecreditnoteattachments::index',compact('creditNote','attachments'));
 }
 public function store(Request $request,SupplierCreditNote $creditNote) {
  abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
  $data=$request->validate(['document'=>['required','file','mimes:pdf,jpg,jpeg,png','max:10240']]);
  $file=$data['document'];
  $path=$file->store('private/supplier-credit-notes/'.auth()->id(),'local');
  CreditNoteAttachment::create([
   'user_id'=>auth()->id(),'credit_note_id'=>$creditNote->id,
   'original_name'=>mb_substr($file->getClientOriginalName(),0,180),
   'stored_path'=>$path,'mime_type'=>$file->getMimeType() ?: 'application/octet-stream',
   'file_size'=>$file->getSize(),
  ]);
  return back()->with('success','Private document uploaded.');
 }
 public function download(SupplierCreditNote $creditNote,CreditNoteAttachment $attachment) {
  abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
  abort_unless((int)$attachment->user_id===(int)auth()->id() && (int)$attachment->credit_note_id===(int)$creditNote->id,404);
  abort_unless(Storage::disk('local')->exists($attachment->stored_path),404);
  return Storage::disk('local')->download($attachment->stored_path,$attachment->original_name);
 }
 public function destroy(SupplierCreditNote $creditNote,CreditNoteAttachment $attachment) {
  abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
  abort_unless((int)$attachment->user_id===(int)auth()->id() && (int)$attachment->credit_note_id===(int)$creditNote->id,404);
  Storage::disk('local')->delete($attachment->stored_path); $attachment->delete();
  return back()->with('success','Attachment deleted.');
 }
}
