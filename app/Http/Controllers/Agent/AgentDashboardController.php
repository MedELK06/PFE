<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\Utilisateur;

class AgentDashboardController extends Controller
{
    public function index()
    {
        $students = Etudiant::with('utilisateur')->get();
        return view('agent.dashboard', compact('students'));
    }

    public function showStudent($id)
    {
        $student = Etudiant::with('utilisateur')->where('id_utilisateur', $id)->firstOrFail();
        return view('agent.student_details', compact('student'));
    }

    public function updateStatus(Request $request, $id)
    {
        $student = Etudiant::where('id_utilisateur', $id)->firstOrFail();
        
        $request->validate([
            'statut' => 'required|in:en cours,accepter,refuser,a couriger',
            'motif' => 'nullable|string'
        ]);

        $student->update([
            'dossier_statut' => $request->statut,
            'motif_decision' => $request->motif
        ]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }

    public function exportExcel()
    {
        $students = Etudiant::with(['utilisateur', 'filiere'])->get();
        
        $csvHeader = [
            'DATE_SOUMISSION', 
            'ID_UTILISATEUR', 
            'NOM', 
            'PRENOM', 
            'CNE_MASSAR', 
            'CIN', 
            'FILIERE', 
            'STATUT', 
            'MOTIF', 
            'EMAIL', 
            'TELEPHONE'
        ];
        
        $csvData = [];

        foreach ($students as $student) {
            $csvData[] = [
                $student->updated_at->format('d/m/Y H:i'),
                $student->id_utilisateur,
                strtoupper($student->utilisateur->nom_util),
                ucfirst($student->utilisateur->prenom_util),
                $student->cne,
                $student->cin,
                $student->filiere->nom ?? 'N/A',
                strtoupper($student->dossier_statut ?? 'EN COURS'),
                $student->motif_decision ?? '-',
                $student->utilisateur->email_util,
                $student->telephone ?? 'N/A'
            ];
        }

        $filename = "Cursus-up_Students_" . date('Y-m-d_H-i') . ".csv";

        $callback = function() use ($csvHeader, $csvData) {
            $file = fopen('php://output', 'w');
            
            // Fix Excel UTF-8 display issues
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); 
            
            // Use Semicolon separator for proper Excel column alignment
            fputcsv($file, $csvHeader, ';'); 
            foreach ($csvData as $row) {
                fputcsv($file, $row, ';');
            }
            fclose($file);
        };

        return Response::stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function profile()
    {
        $agent = Agent::where('id_utilisateur', session('utilisateur_id'))->first();
        return view('agent.profile', compact('agent'));
    }

    public function updateProfile(Request $request)
    {
        $agent = Agent::where('id_utilisateur', session('utilisateur_id'))->first();
        $userId = session('utilisateur_id');
        
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'cin' => 'required|string|max:20',
            'naissance' => 'required|date',
            'telephone' => 'required|string|max:20',
            'email_univ' => 'required|email|max:150|unique:utilisateur,email_util,' . $userId . ',id_utilisateur',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'cin' => $request->cin,
            'naissance' => $request->naissance,
            'telephone' => $request->telephone,
        ];

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'agent_' . $agent->code . '_' . time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/agents');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            
            // Delete old photo if exists and is not default
            if ($agent->photo && file_exists(public_path($agent->photo))) {
                unlink(public_path($agent->photo));
            }

            $file->move($destinationPath, $filename);
            $data['photo'] = 'uploads/agents/' . $filename;
        }

        $agent->update($data);
        
        // Update user record to keep names and email in sync
        $agent->utilisateur->update([
            'nom_util'    => $request->nom,
            'prenom_util' => $request->prenom,
            'email_util'  => $request->email_univ
        ]);

        // Update session data
        session([
            'utilisateur_nom'    => $request->nom,
            'utilisateur_prenom' => $request->prenom,
            'utilisateur_email'  => $request->email_univ,
        ]);

        return redirect()->back()->with('success', 'Votre profil a été mis à jour avec succès.');
    }
}
