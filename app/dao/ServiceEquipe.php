<?php
namespace App\dao;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use App\Exceptions\MonException;

class ServiceEquipe
{
    public function getEquipe($id)
    {
        try {
            $unemploye = DB::table('Equipe')
                ->select()
                ->where('id', '=', $id)
                ->first();
            return $unemploye;
        } catch (QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }
    public function getListeEquipe()
    {
        try {
            $mesEquipes = DB::table('equipe')
                ->select()
                ->get();
            return$mesEquipes;
        }catch (QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }
    public function ajoutEquipe($Id,$CodeEq, $DesiEq)
    {
        try {
            DB::table('equipe')->insert(
                ['Id'=>$Id, 'CodeEq'=>$CodeEq,
                    'DesiEq'=>$DesiEq]);
        } catch (\Illuminate\Database\QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }
    public function modificationEquipe($Id,$CodeEq, $DesiEq){
        try {
            DB::table('equipe')
                ->where('ID', $Id)
                ->update([
                'CodeEq'=>$CodeEq,
                'DesiEq'=>$DesiEq,
            ]);
        } catch (QueryException $e){
            throw new MonException($e->getMessage(),5);
        }
    }
}
