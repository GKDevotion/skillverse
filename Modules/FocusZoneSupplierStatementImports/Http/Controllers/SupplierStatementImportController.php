<?php
namespace Modules\FocusZoneSupplierStatementImports\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
class SupplierStatementImportController extends Controller {
 public function index() { return view('focuszonesupplierstatementimports::index'); }
 public function store(Request $request) {
  $request->validate(['statement_file'=>['required','file','mimes:csv,txt','max:5120']]);
  $path=$request->file('statement_file')->getRealPath();
  $handle=fopen($path,'r');
  if(!$handle) return back()->withErrors(['statement_file'=>'Unable to read uploaded CSV.']);
  $headers=fgetcsv($handle);
  $expected=['statement_date','supplier_name','reference_number','entry_type','debit_amount','credit_amount','currency','description'];
  $headers=is_array($headers)?array_map(fn($v)=>strtolower(trim((string)$v)), $headers):[];
  if($headers!==$expected){fclose($handle);return back()->withErrors(['statement_file'=>'CSV headers must exactly match the sample format.']);}
  $valid=[];$errors=[];$rowNo=1;
  while(($row=fgetcsv($handle))!==false){
   $rowNo++;
   if(count($row)!==count($expected)){ $errors[]="Row {$rowNo}: incorrect number of columns."; continue; }
   $data=array_combine($expected,array_map(fn($v)=>trim((string)$v),$row));
   $validator=Validator::make($data,[
    'statement_date'=>['required','date'],'supplier_name'=>['required','string','max:160'],
    'reference_number'=>['nullable','string','max:100'],'entry_type'=>['required','in:invoice,payment,credit,adjustment'],
    'debit_amount'=>['required','numeric','min:0','max:999999999999'],
    'credit_amount'=>['required','numeric','min:0','max:999999999999'],
    'currency'=>['required','string','size:3'],'description'=>['nullable','string','max:500'],
   ]);
   if($validator->fails()){ $errors[]="Row {$rowNo}: ".$validator->errors()->first(); continue; }
   if(((float)$data['debit_amount']>0 && (float)$data['credit_amount']>0) || ((float)$data['debit_amount']==0 && (float)$data['credit_amount']==0)){
    $errors[]="Row {$rowNo}: enter exactly one non-zero debit or credit.";continue;
   }
   $valid[]=$data;
   if(count($valid)+count($errors)>=2000){$errors[]='Import stopped at 2,000 processed rows.';break;}
  }
  fclose($handle);
  if(!$valid) return back()->withErrors(['statement_file'=>'No valid rows to import. '.implode(' ',$errors)]);
  DB::transaction(function()use($valid){
   foreach($valid as $data){
    $data['user_id']=auth()->id();$data['currency']=strtoupper($data['currency']);
    $data['match_status']='unmatched';
    SupplierStatementLine::create($data);
   }
  });
  return redirect()->route('focus-zone-supplier-statements.index')->with('success',count($valid).' statement rows imported. '.count($errors).' rows skipped.');
 }
}
