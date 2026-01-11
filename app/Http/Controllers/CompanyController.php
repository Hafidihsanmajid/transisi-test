<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\File;

class CompanyController extends Controller
{
    public function create (){
        return view('tambahData');
    }
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:10',
            'email' => 'required|email|max:25',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'website' => 'required|url|max:25',
        ],[
        'nama.required'=>'Nama Wajib diisi',
        'email.required'=>'Email Wajib diisi',
        'website.required'=>'Alamat website Wajib diisi',
        'nama.max'=>'maksimal 10 huruf',
        ]);

        $data = $request->only(['nama', 'email', 'website']);

        // Upload logo jika ada
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('logos'), $filename);
            $data['logo'] = $filename;
        }

        Company::create($data);

        return redirect('/home')->with('success', 'Company berhasil dibuat!');
    }

    // public function edit($id){
    //     //query untuk mengambil data
    //     $data = Company::findOrFail($id);
    //   return view('company.edit',[
    //     'data_edit'=>$data,
    //   ]);
    // }

    public function edit($id)
    {
        $company = Company::findOrFail($id);
        return view('company.edit', compact('company'));
    }
    public function update($id,Request $request){

        Company::where('id',$id)->update([
            'nama'=>$request->nama,
            'email'=>$request->email,
            'logo'=>$request->logo,
            'website'=>$request->website,
        ]);
        return redirect('/home')->with('pesan_update','berhasil update data');
    }
        public function destroy($id)
    {
        $company = Company::findOrFail($id);

        // Hapus logo dari folder jika ada
        if ($company->logo && File::exists(public_path('logos/' . $company->logo))) {
            File::delete(public_path('logos/' . $company->logo));
        }

        $company->delete();

        return redirect('/home')->with('success', 'Company berhasil dihapus.');
    }
}
