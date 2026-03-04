<?php

namespace App\Interfaces;

interface FournisseurServiceInterface
{
        public function  createTypeFournisseur(array $data);
        public function  getTypeFournisseur();

        public function  createFournisseur(array $data);
        public function  getFournisseurs();
         public function getAllFournisseurs();
         public function supprimerFournisseur($id);
         public function updateFournisseur($id, array $data);
}
