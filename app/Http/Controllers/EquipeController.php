<?php

namespace App\Http\Controllers;

use App\dao\ServiceEmploye;
use App\dao\ServiceEquipe;
use Illuminate\Http\Request;
use Exception;


class EquipeController extends Controller{
    public function postAjouterUneEquipe(Request $request){
        try {
            $Id = $request->input('Id');
            $CodeEq = $request->input('CodeEq');
            $DesiEq = $request->input('DesiEq');


            $serviceEquipe = new ServiceEquipe();
            $serviceEquipe-> ajoutEquipe($Id,$CodeEq, $DesiEq);

            return view('home');
        } catch (Exception $e){
            $monErreur = $e->getMessage();
            return view('vues\error', compact('monErreur'));
        }
    }
    public function listerEquipe()
    {
        $uneEquipeService = new ServiceEquipe();
        try {
            $mesEquipes= $uneEquipeService->getListeEquipe();
        } catch (MonException $e){
            $monErreur = $e->getMessage();
            return view('vues/error', compact('monErreur'));
        } catch (Exception $e) {
            $monErreur = $e->getMessage();
            return view('vues/error', compact('monErreur'));
        }
        return view('vues/formEquipeLister', compact('mesEquipes'));
    }
    public function modifier($id)
    {
        $serviceEmploye = new ServiceEquipe();
        try {
            $monEquipe = $serviceEmploye ->getEquipe($id);
            return view('vues/formEquipeModifier', compact('monEquipe'));
        } catch (Exception $e){
            $monErreur = $e->getMessage();
            return view('vues/error', compact('monErreur'));
        }
    }
    public function postmodifier(Request $request, $id)
    {
        try {
            $CodeEq = $request->input('CodeEq');
            $DesiEq = $request->input('DesiEq');

            $serviceEmploye = new ServiceEquipe();
            $serviceEmploye->modificationEquipe($id,$CodeEq, $DesiEq);

            return view('home');
        } catch (Exception $e){
            $monErreur = $e->getMessage();
            return view('vues/error', compact('monErreur'));
        }
    }
}
