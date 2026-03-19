<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devis extends Model
{
    use HasFactory; 

    public function entreprise(){
        return $this->belongsTo(Entreprise::class) ; 
    } 

    protected static function booted(){
        static::creating(
            function(Devis $devis){
                $currentYear = now()->year ; 
                $lastOrder = self::where('year' , $currentYear)->max('order') ; 
                $nextOrder = $lastOrder ? $lastOrder + 1 : 1  ;  

                $devis->year = $currentYear ; 
                $devis->order = $nextOrder ; 
                $devis->immatriculation = sprintf('DEV-%d-%04d' , $currentYear , $nextOrder ) ; 
            }
        ) ; // immatriculation auto incremented and well formatted DEV-2026-0001 
    }

}
