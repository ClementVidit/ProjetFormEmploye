<?php
namespace App\dao;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use App\Exceptions\MonException;

class ServiceEmploye
{
    public function ajoutEmploye($civilite,$nom, $prenom, $pwd, $profil, $interet, $message)
    {
        try {
            DB::table('employe')->insert(
                ['civilite'=>$civilite, 'nom'=>$nom,
                    'prenom'=>$prenom, 'pwd'=>md5($pwd),
                    'profil'=>$profil, 'interet'=>$interet,
                    'message'=>$message]);
        } catch (\Illuminate\Database\QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }
    public  function getListeEmployes()
    {
        try {
            $mesEmployes = DB::table('Employe')
                ->select()
                ->get();
            return $mesEmployes;
        } catch (QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }
    public function getEmploye($id)
    {
        try {
            $unemploye = DB::table('Employe')
                ->select()
                ->where('numEmp', '=', $id)
                ->first();
            return $unemploye;
        } catch (QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }

    public function modificationEmploye($code, $civilite, $prenom, $nom, $pwd, $profil, $interet, $message){
        try {
            DB::table('employe')->where('numEmp', $code) ->update([
                'civilite'=>$civilite,
                'prenom'=>$prenom,
                'nom'=>$nom,
                'pwd'=>$pwd,
                'profil'=>$profil,
                'interet'=>$interet,
                'message'=>$message
            ]);
        } catch (QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }

    public function getEmployePwd($id)
    {
        try {
            $unPwd = DB::table('employe')
                ->select('pwd')
                ->where('numEmp', '=', $id)
                ->first();
            return $unPwd->pwd;
        }catch (QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }
}
