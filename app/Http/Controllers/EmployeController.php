<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\dao\ServiceEmploye;

class EmployeController extends Controller
{
    public function postAjouterEmploye(Request $request){
        try {
            $civilite = $request->input('civilite');
            $nom = $request->input('nom');
            $prenom = $request->input('prenom');
            $pwd = $request->input('passe');
            $profil = $request->input('profil');
            $interet = $request->input('interet');
            $message = "";

            $serviceEmploye = new ServiceEmploye();
            $serviceEmploye-> ajoutEmploye($civilite,$nom, $prenom, $pwd, $profil, $interet, $message);

            return view('home');
        } catch (Exception $e){
            $monErreur = $e->getMessage();
            return view('vues\error', compact('monErreur'));
        }
    }
    public function listerEmployes()
    {
        $unEmlployeService = new ServiceEmploye();
        try {
            $mesEmployes = $unEmlployeService->getListeEmployes();
        } catch (MonException $e){
            $monErreur = $e->getMessage();
            return view('vues/error', compact('monErreur'));
        } catch (Exception $e) {
            $monErreur = $e->getMessage();
            return view('vues/error', compact('monErreur'));
        }
        return view('vues/formEmployeLister', compact('mesEmployes'));
    }

    public function modifier($id)
    {
        $serviceEmploye = new ServiceEmploye();
        try {
            $unEmploye = $serviceEmploye ->getEmploye($id);
            return view('vues/formEmployeModifier', compact('unEmploye'));
        } catch (Exception $e){
            $monErreur = $e->getMessage();
            return view('vues/error', compact('monErreur'));
        }

    }

    public function postmodifier(Request $request, $id)
    {
        try {
            $civilite = $request->input('civi');
            $prenom = $request->input('prenom');
            $nom= $request->input('nom');
            $pwd = $request->input('passe');
            $profil = $request->input('profil');
            $interet = $request->input('interet');
            $message = $request->input('le-message');

            $serviceEmploye = new ServiceEmploye();
            $mdp = $serviceEmploye->getEmployePwd($id);
            if($mdp != $pwd){
                $pwd = md5($pwd);
            }

            $serviceEmploye = new ServiceEmploye();
            $serviceEmploye->modificationEmploye($id,$civilite,$prenom, $nom,$pwd, $profil, $interet,$message);

            return view('home');
        } catch (Exception $e){
            $monErreur = $e->getMessage();
            return view('vues/error', compact('monErreur'));
        }
    }
}
