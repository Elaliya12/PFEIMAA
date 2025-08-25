<?php

   namespace App\Models;

   use Illuminate\Database\Eloquent\Model;

   class Comment extends Model
   {
       protected $fillable = ['rapport_id', 'encadrant_id', 'content'];

       public function rapport()
       {
           return $this->belongsTo(Rapport::class);
       }

       public function encadrant()
       {
           return $this->belongsTo(Encadrant::class);
       }
   }