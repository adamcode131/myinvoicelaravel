<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use App\Models\Facture;
use Illuminate\Http\Request;

class mycontroller extends Controller
{
    //

    public function getNombreDevis(){
        $devis = Devis::count() ; 
        return $devis ;
    }

    public function getNombreFactures(){
        $factures  = Facture::count() ; 
        return $factures ; 
    }
}
