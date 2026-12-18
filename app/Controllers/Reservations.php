<?php namespace App\Controllers;

use App\Models\ModeleReservation;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\RESTful\ResourceController;

class Reservations extends ResourceController
{
    use ResponseTrait;

    // récupérer toutes les réservations
    public function index()
    {
        $modRes = new ModeleReservation();
        $donnees = $modRes->getReservations();
        return $this->respond($donnees);
    }

    // récupérer une réservation
    public function show($noreservation = null)
    {
        $modRes = new ModeleReservation();
        $donnees = $modRes->getReservation($noreservation);
        if ($donnees) {
            return $this->respond($donnees);
        } else {
            return $this->failNotFound('Pas de réservation avec le numéro '.$noreservation);
        }
    }

    // créer une réservation
    public function create()
    {
        $modRes = new ModeleReservation();
        $json = $this->request->getJSON(true) ?? [];

        $donnees = [
            'NOTRAVERSEE'   => $json['notraversee']   ?? $this->request->getVar('notraversee'),
            'NOCLIENT'      => $json['noclient']      ?? $this->request->getVar('noclient'),
            'DATEHEURE'     => $json['dateheure']     ?? $this->request->getVar('dateheure') ?? date('Y-m-d H:i:s'),
            'MONTANTTOTAL'  => $json['montanttotal']  ?? $this->request->getVar('montanttotal'),
            'PAYE'          => $json['paye']          ?? $this->request->getVar('paye') ?? 0,
            'MODEREGLEMENT' => $json['modereglement'] ?? $this->request->getVar('modereglement'),
            'PORTDEPART'    => $json['portDepart']    ?? $this->request->getVar('portDepart'),
            'PORTARRIVEE'   => $json['portArrivee']   ?? $this->request->getVar('portArrivee'),
            'DATEHEUREDEPART' => $json['dateheuredepart'] ?? $this->request->getVar('dateheuredepart')
        ];
        $modRes->ajouterReservation($donnees);

        $response = [
            'status'   => 201,
            'error'    => null,
            'messages' => [
                'success' => 'Réservation créée.'
            ]
        ];
        return $this->respondCreated($response);
    }

    // mettre à jour une réservation
    public function update($noreservation = null)
    {
        $modRes = new ModeleReservation();
        if (!$modRes->getReservation($noreservation)) {
            return $this->failNotFound('Pas de réservation avec le numéro '.$noreservation);
        }

        $json = $this->request->getJSON(true) ?? [];
        $donnees = [
            'NOTRAVERSEE'   => $json['notraversee']   ?? $this->request->getVar('notraversee'),
            'NOCLIENT'      => $json['noclient']      ?? $this->request->getVar('noclient'),
            'DATEHEURE'     => $json['dateheure']     ?? $this->request->getVar('dateheure'),
            'MONTANTTOTAL'  => $json['montanttotal']  ?? $this->request->getVar('montanttotal'),
            'PAYE'          => $json['paye']          ?? $this->request->getVar('paye'),
            'MODEREGLEMENT' => $json['modereglement'] ?? $this->request->getVar('modereglement'),
            'PORTDEPART'    => $json['portDepart']    ?? $this->request->getVar('portDepart'),
            'PORTARRIVEE'   => $json['portArrivee']   ?? $this->request->getVar('portArrivee'),
            'DATEHEUREDEPART' => $json['dateheuredepart'] ?? $this->request->getVar('dateheuredepart')
        ];
        // on ne modifie que les champs réellement envoyés
        $donnees = array_filter($donnees, fn($v) => $v !== null);

        $modRes->modifierReservation($noreservation, $donnees);
        $response = [
            'status'   => 200,
            'error'    => null,
            'messages' => [
                'success' => 'Réservation mise à jour.'
            ]
        ];
        return $this->respond($response);
    }

    // supprimer une réservation
    public function delete($noreservation = null)
    {
        $modRes = new ModeleReservation();
        $donnees = $modRes->getReservation($noreservation);
        if ($donnees) {
            $modRes->supprimerReservation($noreservation);
            $response = [
                'status'   => 200,
                'error'    => null,
                'messages' => [
                    'success' => 'Réservation supprimée.'
                ]
            ];
            return $this->respondDeleted($response);
        } else {
            return $this->failNotFound('Pas de réservation avec le numéro '.$noreservation);
        }
    }
}