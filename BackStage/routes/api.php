<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
use App\Http\Controllers\EntrepriseController;

        Route::get('/entreprises', [EntrepriseController::class, 'index']);
        Route::post('/entreprises', [EntrepriseController::class, 'store']);
        Route::get('/entreprises/{entreprise}', [EntrepriseController::class, 'show']);
        Route::put('/entreprises/{entreprise}', [EntrepriseController::class, 'update']);
        Route::delete('/entreprises/{entreprise}', [EntrepriseController::class,'destroy']);


        use App\Http\Controllers\UtilisateurController;      

        Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
        Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
        Route::post('/login', [UtilisateurController::class, 'login']);
        Route::get('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'show']);
        Route::put('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'update']);
        Route::delete('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'destroy']);
 


use App\Http\Controllers\StockController;

Route::get('/stocks', [StockController::class, 'index']);
Route::post('/stocks', [StockController::class, 'store']);
Route::get('/stocks/{id}', [StockController::class, 'show']);
Route::put('/stocks/{id}', [StockController::class, 'update']);
Route::delete('/stocks/{id}', [StockController::class, 'destroy']);


use App\Http\Controllers\RoleController;

Route::get('/roles', [RoleController::class, 'index']);
Route::post('/roles', [RoleController::class, 'store']);
Route::get('/roles/{role}', [RoleController::class, 'show']);
Route::put('/roles/{role}', [RoleController::class, 'update']);
Route::delete('/roles/{role}', [RoleController::class, 'destroy']);



use App\Http\Controllers\MaterielInterneController;

Route::get('/materiels', [MaterielInterneController::class, 'index']);
Route::post('/materiels', [MaterielInterneController::class, 'store']);
Route::get('/materiels/{materielInterne}', [MaterielInterneController::class, 'show']);
Route::put('/materiels/{materielInterne}', [MaterielInterneController::class, 'update']);
Route::delete('/materiels/{materielInterne}', [MaterielInterneController::class, 'destroy']);



use App\Http\Controllers\MaterielFournisseurController;

Route::get('/materiels-fournisseurs', [MaterielFournisseurController::class, 'index']);
Route::post('/materiels-fournisseurs', [MaterielFournisseurController::class, 'store']);
Route::get('/materiels-fournisseurs/{id}', [MaterielFournisseurController::class, 'show']);
Route::put('/materiels-fournisseurs/{id}', [MaterielFournisseurController::class, 'update']);
Route::delete('/materiels-fournisseurs/{id}', [MaterielFournisseurController::class, 'destroy']);



use App\Http\Controllers\FournisseurController;

Route::get('/fournisseurs', [FournisseurController::class, 'index']);
Route::post('/fournisseurs', [FournisseurController::class, 'store']);
Route::get('/fournisseurs/{id}', [FournisseurController::class, 'show']);
Route::put('/fournisseurs/{id}', [FournisseurController::class, 'update']);
Route::delete('/fournisseurs/{id}', [FournisseurController::class, 'destroy']);
 



use App\Http\Controllers\AssociationMaterielFournisseurController;

Route::get('/association-materiel-fournisseur', [AssociationMaterielFournisseurController::class, 'index']); // Liste des associations matériel-fournisseur
Route::post('/association-materiel-fournisseur', [AssociationMaterielFournisseurController::class, 'store']); // Créer une nouvelle association matériel-fournisseur
Route::get('/association-materiel-fournisseur/{id}', [AssociationMaterielFournisseurController::class, 'show']); // Afficher une association matériel-fournisseur spécifique
Route::put('/association-materiel-fournisseur/{id}', [AssociationMaterielFournisseurController::class, 'update']); // Mettre à jour une association matériel-fournisseur
Route::delete('/association-materiel-fournisseur/{id}', [AssociationMaterielFournisseurController::class, 'destroy']); // Supprimer une association matériel-fournisseur


use App\Http\Controllers\AssociationFournisseurEntrepriseController;

Route::get('/associations-fournisseur-entreprise', [AssociationFournisseurEntrepriseController::class, 'index']);
Route::post('/associations-fournisseur-entreprise', [AssociationFournisseurEntrepriseController::class, 'store']);
Route::get('/associations-fournisseur-entreprise/{id}', [AssociationFournisseurEntrepriseController::class, 'show']);
Route::put('/associations-fournisseur-entreprise/{id}', [AssociationFournisseurEntrepriseController::class, 'update']);
Route::delete('/associations-fournisseur-entreprise/{id}', [AssociationFournisseurEntrepriseController::class, 'destroy']);


use App\Http\Controllers\AssociationEntrepriseUtilisateurController;

Route::get('/associations-entreprise-utilisateur', [AssociationEntrepriseUtilisateurController::class, 'index']);
Route::post('/associations-entreprise-utilisateur', [AssociationEntrepriseUtilisateurController::class, 'store']);
Route::get('/associations-entreprise-utilisateur/{association}', [AssociationEntrepriseUtilisateurController::class, 'show']);
Route::put('/associations-entreprise-utilisateur/{association}', [AssociationEntrepriseUtilisateurController::class, 'update']);
Route::delete('/associations-entreprise-utilisateur/{association}', [AssociationEntrepriseUtilisateurController::class, 'destroy']);

use App\Http\Controllers\AssociationEntrepriseStockController;

Route::get('/associations-entreprise-stock', [AssociationEntrepriseStockController::class, 'index']);
Route::post('/associations-entreprise-stock', [AssociationEntrepriseStockController::class, 'store']);
Route::get('/associations-entreprise-stock/{id}', [AssociationEntrepriseStockController::class, 'show']);
Route::put('/associations-entreprise-stock/{id}', [AssociationEntrepriseStockController::class, 'update']);
Route::delete('/associations-entreprise-stock/{id}', [AssociationEntrepriseStockController::class, 'destroy']);


use App\Http\Controllers\AssociationEntrepriseMaterielController;

Route::get('/associations-entreprise-materiel', [AssociationEntrepriseMaterielController::class, 'index']);
Route::post('/associations-entreprise-materiel', [AssociationEntrepriseMaterielController::class, 'store']);
Route::get('/associations-entreprise-materiel/{association}', [AssociationEntrepriseMaterielController::class, 'show']);
Route::put('/associations-entreprise-materiel/{association}', [AssociationEntrepriseMaterielController::class, 'update']);
Route::delete('/associations-entreprise-materiel/{association}', [AssociationEntrepriseMaterielController::class, 'destroy']);


use App\Http\Controllers\PrivilegeController;

Route::get('/privileges', [PrivilegeController::class, 'index']);
Route::post('/privileges', [PrivilegeController::class, 'store']);
Route::get('/privileges/{id}', [PrivilegeController::class, 'show']);
Route::put('/privileges/{id}', [PrivilegeController::class, 'update']);
Route::delete('/privileges/{id}', [PrivilegeController::class, 'destroy']);




use App\Http\Controllers\PolygonController;

Route::get('/polygons', [PolygonController::class, 'index']);
Route::get('/polygons/{id}', [PolygonController::class, 'show']);
Route::post('/polygons', [PolygonController::class, 'store']);
Route::put('/polygons/{id}', [PolygonController::class, 'update']);
Route::delete('/polygons/{id}', [PolygonController::class, 'destroy']);


use App\Http\Controllers\ChantierController;

Route::get('/chantiers', [ChantierController::class, 'index']);
Route::get('/chantiers/{id}', [ChantierController::class, 'show']);
Route::post('/chantiers', [ChantierController::class, 'store']);
Route::put('/chantiers/{id}', [ChantierController::class, 'update']);
Route::delete('/chantiers/{id}', [ChantierController::class, 'destroy']);


use App\Http\Controllers\AssociationPrivilegesRoleController;

Route::get('/association-privileges-roles', [AssociationPrivilegesRoleController::class, 'index']);
Route::get('/association-privileges-roles/{id}', [AssociationPrivilegesRoleController::class, 'show']);
Route::post('/association-privileges-roles', [AssociationPrivilegesRoleController::class, 'store']);
Route::put('/association-privileges-roles/{id}', [AssociationPrivilegesRoleController::class, 'update']);
Route::delete('/association-privileges-roles/{idP}/{idR}', [AssociationPrivilegesRoleController::class, 'destroy']);


use App\Http\Controllers\AssociationChantierPolygonController;

Route::get('/association-chantier-polygon', [AssociationChantierPolygonController::class, 'index']);
Route::get('/association-chantier-polygon/{id}', [AssociationChantierPolygonController::class, 'show']);
Route::post('/association-chantier-polygon', [AssociationChantierPolygonController::class, 'store']);
Route::put('/association-chantier-polygon/{id}', [AssociationChantierPolygonController::class, 'update']);
Route::delete('/association-chantier-polygon/{id}', [AssociationChantierPolygonController::class, 'destroy']);


use App\Http\Controllers\ProjetController;

Route::get('/projets', [ProjetController::class, 'index']); // Liste des projets
Route::post('/projets', [ProjetController::class, 'store']); // Créer un nouveau projet
Route::get('/projets/{id}', [ProjetController::class, 'show']); // Afficher un projet spécifique
Route::put('/projets/{id}', [ProjetController::class, 'update']); // Mettre à jour un projet
Route::delete('/projets/{id}', [ProjetController::class, 'destroy']); // Supprimer un projet


use App\Http\Controllers\PlanificationController;

Route::get('/planifications', [PlanificationController::class, 'index']); // Liste des planifications
Route::post('/planifications', [PlanificationController::class, 'store']); // Créer une nouvelle planification
Route::get('/planifications/{id}', [PlanificationController::class, 'show']); // Afficher une planification spécifique
Route::put('/planifications/{id}', [PlanificationController::class, 'update']); // Mettre à jour une planification
Route::delete('/planifications/{id}', [PlanificationController::class, 'destroy']); // Supprimer une planification


use App\Http\Controllers\AssociationPlanificationProjetController;

Route::get('/association-planification-projet', [AssociationPlanificationProjetController::class, 'index']); // Liste des associations planification-projet
Route::post('/association-planification-projet', [AssociationPlanificationProjetController::class, 'store']); // Créer une nouvelle association planification-projet
Route::get('/association-planification-projet/{id}', [AssociationPlanificationProjetController::class, 'show']); // Afficher une association planification-projet spécifique
Route::put('/association-planification-projet/{id}', [AssociationPlanificationProjetController::class, 'update']); // Mettre à jour une association planification-projet
Route::delete('/association-planification-projet/{id}', [AssociationPlanificationProjetController::class, 'destroy']); // Supprimer une association planification-projet


use App\Http\Controllers\PointageController;

Route::get('/pointages', [PointageController::class, 'index']); // Liste des pointages
Route::post('/pointages', [PointageController::class, 'store']); // Créer un nouveau pointage
Route::get('/pointages/{id}', [PointageController::class, 'show']); // Afficher un pointage spécifique
Route::put('/pointages/{id}', [PointageController::class, 'update']); // Mettre à jour un pointage
Route::delete('/pointages/{id}', [PointageController::class, 'destroy']); // Supprimer un pointage

use App\Http\Controllers\AssociationPointageEntrepriseController;

Route::get('/association-pointage-entreprise', [AssociationPointageEntrepriseController::class, 'index']); // Liste des associations pointage-entreprise
Route::post('/association-pointage-entreprise', [AssociationPointageEntrepriseController::class, 'store']); // Créer une nouvelle association pointage-entreprise
Route::get('/association-pointage-entreprise/{id}', [AssociationPointageEntrepriseController::class, 'show']); // Afficher une association pointage-entreprise spécifique
Route::put('/association-pointage-entreprise/{id}', [AssociationPointageEntrepriseController::class, 'update']); // Mettre à jour une association pointage-entreprise
Route::delete('/association-pointage-entreprise/{id}', [AssociationPointageEntrepriseController::class, 'destroy']); // Supprimer une association pointage-entreprise

use App\Http\Controllers\TypedocumentController;

Route::get('/typedocuments', [TypedocumentController::class, 'index']); // Liste des types de documents
Route::post('/typedocuments', [TypedocumentController::class, 'store']); // Créer un nouveau type de document
Route::get('/typedocuments/{id}', [TypedocumentController::class, 'show']); // Afficher un type de document spécifique
Route::put('/typedocuments/{id}', [TypedocumentController::class, 'update']); // Mettre à jour un type de document
Route::delete('/typedocuments/{id}', [TypedocumentController::class, 'destroy']); // Supprimer un type de document


use App\Http\Controllers\AssociationTypedocumentEntrepriseController;

Route::get('/associations-typedocument-entreprise', [AssociationTypedocumentEntrepriseController::class, 'index']);
Route::post('/associations-typedocument-entreprise', [AssociationTypedocumentEntrepriseController::class, 'store']);
Route::get('/associations-typedocument-entreprise/{id}', [AssociationTypedocumentEntrepriseController::class, 'show']);
Route::put('/associations-typedocument-entreprise/{id}', [AssociationTypedocumentEntrepriseController::class, 'update']);
Route::delete('/associations-typedocument-entreprise/{id}', [AssociationTypedocumentEntrepriseController::class, 'destroy']);

use App\Http\Controllers\DepartementController;

Route::get('/departements', [DepartementController::class, 'index']); // Liste des départements
Route::post('/departements', [DepartementController::class, 'store']); // Créer un nouveau département
Route::get('/departements/{id}', [DepartementController::class, 'show']); // Afficher un département spécifique
Route::put('/departements/{id}', [DepartementController::class, 'update']); // Mettre à jour un département
Route::delete('/departements/{id}', [DepartementController::class, 'destroy']); // Supprimer un département

use App\Http\Controllers\ServiceController;

Route::get('/services', [ServiceController::class, 'index']); // Liste des services
Route::post('/services', [ServiceController::class, 'store']); // Créer un nouveau service
Route::get('/services/{id}', [ServiceController::class, 'show']); // Afficher un service spécifique
Route::put('/services/{id}', [ServiceController::class, 'update']); // Mettre à jour un service
Route::delete('/services/{id}', [ServiceController::class, 'destroy']); // Supprimer un service

use App\Http\Controllers\AssociationDepartementServiceController;

Route::get('/association-departement-service', [AssociationDepartementServiceController::class, 'index']); // Liste des associations département-service
Route::post('/association-departement-service', [AssociationDepartementServiceController::class, 'store']); // Créer une nouvelle association département-service
Route::get('/association-departement-service/{id}', [AssociationDepartementServiceController::class, 'show']); // Afficher une association département-service spécifique
Route::put('/association-departement-service/{id}', [AssociationDepartementServiceController::class, 'update']); // Mettre à jour une association département-service
Route::delete('/association-departement-service/{id}', [AssociationDepartementServiceController::class, 'destroy']); // Supprimer une association département-service

use App\Http\Controllers\RisqueController;

Route::get('/risques', [RisqueController::class, 'index']); // Liste des risques
Route::post('/risques', [RisqueController::class, 'store']); // Créer un nouveau risque
Route::get('/risques/{id}', [RisqueController::class, 'show']); // Afficher un risque spécifique
Route::put('/risques/{id}', [RisqueController::class, 'update']); // Mettre à jour un risque
Route::delete('/risques/{id}', [RisqueController::class, 'destroy']); // Supprimer un risque

use App\Http\Controllers\TypeRisqueController;

Route::get('/types-risque', [TypeRisqueController::class, 'index']); // Liste des types de risque
Route::post('/types-risque', [TypeRisqueController::class, 'store']); // Créer un nouveau type de risque
Route::get('/types-risque/{id}', [TypeRisqueController::class, 'show']); // Afficher un type de risque spécifique
Route::put('/types-risque/{id}', [TypeRisqueController::class, 'update']); // Mettre à jour un type de risque
Route::delete('/types-risque/{id}', [TypeRisqueController::class, 'destroy']); // Supprimer un type de risque

use App\Http\Controllers\AssociationRisqueTypeRisqueController;

Route::get('/associations-risque-type_risque', [AssociationRisqueTypeRisqueController::class, 'index']); // Liste des associations risque-type_risque
Route::post('/associations-risque-type_risque', [AssociationRisqueTypeRisqueController::class, 'store']); // Créer une nouvelle association risque-type_risque
Route::get('/associations-risque-type_risque/{id_risque}/{id_type_risque}', [AssociationRisqueTypeRisqueController::class, 'show']); // Afficher une association risque-type_risque spécifique
Route::delete('/associations-risque-type_risque/{id_risque}/{id_type_risque}', [AssociationRisqueTypeRisqueController::class, 'destroy']); // Supprimer une association risque-type_risque

use  App\Http\Controllers\EmployeControler;

Route::get('/employes', [EmployeControler::class, 'index']);
Route::post('/employes', [EmployeControler::class, 'store']);
Route::get('/employes/{id}', [EmployeControler::class, 'show']);
Route::put('/employes/{id}', [EmployeControler::class, 'update']);
Route::delete('/employes/{id}', [EmployeControler::class, 'destroy']);



use App\Http\Controllers\AssociationEchantierEmployeController;

Route::get('/AssociationEchantierEmployeController', [AssociationEchantierEmployeController::class, 'index']);
Route::post('/AssociationEchantierEmployeController', [AssociationEchantierEmployeController::class, 'store']);
Route::get('/AssociationEchantierEmployeController/{id}', [AssociationEchantierEmployeController::class, 'show']);
Route::put('/AssociationEchantierEmployeController/{id}', [AssociationEchantierEmployeController::class, 'update']);
Route::delete('/AssociationEchantierEmployeController/{idch}/{idep}', [AssociationEchantierEmployeController::class, 'destroy']);

use App\Http\Controllers\LesmatierspremierController;
Route::get('/lesmatierspremiers', [LesmatierspremierController::class, 'index']);
Route::post('/lesmatierspremiers', [LesmatierspremierController::class, 'store']);
Route::get('/lesmatierspremiers/{id}', [LesmatierspremierController::class, 'show']);
Route::put('/lesmatierspremiers/{id}', [LesmatierspremierController::class, 'update']);
Route::delete('/lesmatierspremiers/{id}', [LesmatierspremierController::class, 'destroy']);

use App\Http\Controllers\AssociationMatierePremiereStockController;

Route::get('/association_matiere_premiere_stock', [AssociationMatierePremiereStockController::class, 'index']);
Route::post('/association_matiere_premiere_stock', [AssociationMatierePremiereStockController::class, 'store']);
Route::get('/association_matiere_premiere_stock/{id}', [AssociationMatierePremiereStockController::class, 'show']);
Route::put('/association_matiere_premiere_stock/{id}', [AssociationMatierePremiereStockController::class, 'update']);
Route::delete('/association_matiere_premiere_stock/{idS}/{idM}', [AssociationMatierePremiereStockController::class, 'destroy']);

use App\Http\Controllers\ProduitController;

Route::get('/produits', [ProduitController::class, 'index']);
Route::post('/produits', [ProduitController::class, 'store']);
Route::get('/produits/{id}', [ProduitController::class, 'show']);
Route::put('/produits/{id}', [ProduitController::class, 'update']);
Route::delete('/produits/{id}', [ProduitController::class, 'destroy']);


use App\Http\Controllers\AssociationProduitStockController;

Route::get('/associations_produit_stock', [AssociationProduitStockController::class, 'index']);
Route::post('/associations_produit_stock', [AssociationProduitStockController::class, 'store']);
Route::get('/associations_produit_stock/{id}', [AssociationProduitStockController::class, 'show']);
Route::put('/associations_produit_stock/{id}', [AssociationProduitStockController::class, 'update']);
Route::delete('/associations_produit_stock/{idp}/{ids}', [AssociationProduitStockController::class, 'destroy']);


use App\Http\Controllers\SousTypeDeConstructionController;

Route::get('/sous-types-construction', [SousTypeDeConstructionController::class, 'index']);
Route::post('/sous-types-construction', [SousTypeDeConstructionController::class, 'store']);
Route::get('/sous-types-construction/{id}', [SousTypeDeConstructionController::class, 'show']);
Route::put('/sous-types-construction/{id}', [SousTypeDeConstructionController::class, 'update']);
Route::delete('/sous-types-construction/{id}', [SousTypeDeConstructionController::class, 'destroy']);

use App\Http\Controllers\TypeDeConstructionController;

Route::get('/typesconstruction', [TypeDeConstructionController::class, 'index']);
Route::post('/typesconstruction', [TypeDeConstructionController::class, 'store']);
Route::get('/typesconstruction/{id}', [TypeDeConstructionController::class, 'show']);
Route::put('/typesconstruction/{id}', [TypeDeConstructionController::class, 'update']);
Route::delete('/typesconstruction/{id}', [TypeDeConstructionController::class, 'destroy']);

use App\Http\Controllers\stype_construction_type_de_constructionController;


Route::get('/stype_construction_type_de_construction', [stype_construction_type_de_constructionController::class, 'index']);
Route::post('/stype_construction_type_de_construction', [stype_construction_type_de_constructionController::class, 'store']);
Route::get('/stype_construction_type_de_construction/{id}', [stype_construction_type_de_constructionController::class, 'show']);
Route::put('/stype_construction_type_de_construction/{id}', [stype_construction_type_de_constructionController::class, 'update']);
Route::delete('/stype_construction_type_de_construction/{id}', [stype_construction_type_de_constructionController::class, 'destroy']);

use App\Http\Controllers\TacheController;

Route::get('/taches', [TacheController::class, 'index']);
Route::post('/taches', [TacheController::class, 'store']);
Route::get('/taches/{id}', [TacheController::class, 'show']);
Route::put('/taches/{id}', [TacheController::class, 'update']);
Route::delete('/taches/{id}', [TacheController::class, 'destroy']);

use App\Http\Controllers\AssenierParController;

Route::get('/assenierspar', [AssenierParController::class, 'index']);
Route::post('/assenierspar', [AssenierParController::class, 'store']);
Route::get('/assenierspar/{id}', [AssenierParController::class, 'show']);
Route::put('/assenierspar/{id}', [AssenierParController::class, 'update']);
Route::delete('/assenierspar/{id}', [AssenierParController::class, 'destroy']);

use App\Http\Controllers\ValiderParController;

Route::get('/validerpar', [ValiderParController::class, 'index']);
Route::post('/validerpar', [ValiderParController::class, 'store']);
Route::get('/validerpar/{id}', [ValiderParController::class, 'show']);
Route::put('/validerpar/{id}', [ValiderParController::class, 'update']);
Route::delete('/validerpar/{id}', [ValiderParController::class, 'destroy']);


use App\Http\Controllers\AssenieraController;

Route::get('/assenieras', [AssenieraController::class, 'index']);
Route::post('/assenieras', [AssenieraController::class, 'store']);
Route::get('/assenieras/{id}', [AssenieraController::class, 'show']);
Route::put('/assenieras/{id}', [AssenieraController::class, 'update']);
Route::delete('/assenieras/{id}', [AssenieraController::class, 'destroy']);


use App\Http\Controllers\AssociationProjetTacheController;

Route::get('/associations_projet_tache', [AssociationProjetTacheController::class, 'index']);
Route::post('/associations_projet_tache', [AssociationProjetTacheController::class, 'store']);
Route::get('/associations_projet_tache/{id}', [AssociationProjetTacheController::class, 'show']);
Route::put('/associations_projet_tache/{id}', [AssociationProjetTacheController::class, 'update']);
Route::delete('/associations_projet_tache/{id}', [AssociationProjetTacheController::class, 'destroy']);

use App\Http\Controllers\AssociationChantierProjetController;

Route::get('/association_chantier_projet', [associationchantierprojetController::class, 'index']);
Route::post('/association_chantier_projet', [associationchantierprojetController::class, 'store']);
Route::get('/association_chantier_projet/{id}', [associationchantierprojetController::class, 'show']);
Route::put('/association_chantier_projet/{id}', [associationchantierprojetController::class, 'update']);
Route::delete('/association_chantier_projet/{id}', [associationchantierprojetController::class, 'destroy']);


use App\Http\Controllers\AssociationDepartementEntrepriseController;

Route::get('/association_departement_entreprise', [AssociationDepartementEntrepriseController::class, 'index']);
Route::post('/association_departement_entreprise', [AssociationDepartementEntrepriseController::class, 'store']);
Route::get('/association_departement_entreprise/{id}', [AssociationDepartementEntrepriseController::class, 'show']);
Route::put('/association_departement_entreprise/{id}', [AssociationDepartementEntrepriseController::class, 'update']);
Route::delete('/association_departement_entreprise/{id}', [AssociationDepartementEntrepriseController::class, 'destroy']);


use App\Http\Controllers\TypePrimeController;

Route::get('/typesprimes', [TypePrimeController::class, 'index']);
Route::post('/typesprimes', [TypePrimeController::class, 'store']);
Route::get('/typesprimes/{id}', [TypePrimeController::class, 'show']);
Route::put('/typesprimes/{id}', [TypePrimeController::class, 'update']);
Route::delete('/typesprimes/{id}', [TypePrimeController::class, 'destroy']);


use App\Http\Controllers\AssociationTypePrimeEntrepriseController;

Route::get('/associations-type-prime-entreprise', [AssociationTypePrimeEntrepriseController::class, 'index']);
Route::post('/associations-type-prime-entreprise', [AssociationTypePrimeEntrepriseController::class, 'store']);
Route::get('/associations-type-prime-entreprise/{id}', [AssociationTypePrimeEntrepriseController::class, 'show']);
Route::put('/associations-type-prime-entreprise/{id}', [AssociationTypePrimeEntrepriseController::class, 'update']);
Route::delete('/associations-type-prime-entreprise/{id}', [AssociationTypePrimeEntrepriseController::class, 'destroy']);


use App\Http\Controllers\AssociationProduitEntrepriseController;

Route::get('/associations-produits-entreprises', [AssociationProduitEntrepriseController::class, 'index']);
Route::post('/associations-produits-entreprises', [AssociationProduitEntrepriseController::class, 'store']);
Route::get('/associations-produits-entreprises/{id}', [AssociationProduitEntrepriseController::class, 'show']);
Route::put('/associations-produits-entreprises/{id}', [AssociationProduitEntrepriseController::class, 'update']);
Route::delete('/associations-produits-entreprises/{id}', [AssociationProduitEntrepriseController::class, 'destroy']);


use App\Http\Controllers\AssociationStockEntrepriseController;

Route::get('/association_stock_entreprise', [AssociationStockEntrepriseController::class, 'index']);
Route::post('/association_stock_entreprise', [AssociationStockEntrepriseController::class, 'store']);
Route::get('/association_stock_entreprise/{id}', [AssociationStockEntrepriseController::class, 'show']);
Route::put('/association_stock_entreprise/{id}', [AssociationStockEntrepriseController::class, 'update']);
Route::delete('/association_stock_entreprise/{id}', [AssociationStockEntrepriseController::class, 'destroy']);


use App\Http\Controllers\matiere_premiere_entrepriseController;

Route::get('/matiere_premiere_entreprise', [matiere_premiere_entrepriseController::class, 'index']);
Route::post('/matiere_premiere_entreprise', [matiere_premiere_entrepriseController::class, 'store']);
Route::get('/matiere_premiere_entreprise/{id}', [matiere_premiere_entrepriseController::class, 'show']);
Route::put('/matiere_premiere_entreprise/{id}', [matiere_premiere_entrepriseController::class, 'update']);
Route::delete('/matiere_premiere_entreprise/{id}', [matiere_premiere_entrepriseController::class, 'destroy']);


use App\Http\Controllers\AssociationTypeConstructionProjetController;

Route::get('/association_type_construction_projet', [AssociationTypeConstructionProjetController::class, 'index']);
Route::post('/association_type_construction_projet', [AssociationTypeConstructionProjetController::class, 'store']);
Route::get('/association_type_construction_projet/{id}', [AssociationTypeConstructionProjetController::class, 'show']);
Route::put('/association_type_construction_projet/{id}', [AssociationTypeConstructionProjetController::class, 'update']);
Route::delete('/association_type_construction_projet/{id}', [AssociationTypeConstructionProjetController::class, 'destroy']);


use App\Http\Controllers\RapportAnalystiqueController;

Route::get('/rapportanalystique', [RapportAnalystiqueController::class, 'index']);
Route::post('/rapportanalystique', [RapportAnalystiqueController::class, 'store']);
Route::get('/rapportanalystique/{id}', [RapportAnalystiqueController::class, 'show']);
Route::put('/rapportanalystique/{id}', [RapportAnalystiqueController::class, 'update']);
Route::delete('/rapportanalystique/{id}', [RapportAnalystiqueController::class, 'destroy']);


use App\Http\Controllers\RealiseeParController;

Route::get('/realiseepar', [RealiseeParController::class, 'index']);
Route::post('/realiseepar', [RealiseeParController::class, 'store']);
Route::get('/realiseepar/{id}', [RealiseeParController::class, 'show']);
Route::put('/realiseepar/{id}', [RealiseeParController::class, 'update']);
Route::delete('/realiseepar/{id}', [RealiseeParController::class, 'destroy']);


use App\Http\Controllers\AssociationProjetEntrepriseController;

Route::get('/association_projet_entreprise', [AssociationProjetEntrepriseController::class, 'index']);
Route::post('/association_projet_entreprise', [AssociationProjetEntrepriseController::class, 'store']);
Route::get('/association_projet_entreprise/{id}', [AssociationProjetEntrepriseController::class, 'show']);
Route::put('/association_projet_entreprise/{id}', [AssociationProjetEntrepriseController::class, 'update']);
Route::delete('/association_projet_entreprise/{id}', [AssociationProjetEntrepriseController::class, 'destroy']);

use App\Http\Controllers\AssociationEmployeEntrepriseController;

Route::get('/association_employe_entreprise', [AssociationEmployeEntrepriseController::class, 'index']);
Route::post('/association_employe_entreprise', [AssociationEmployeEntrepriseController::class, 'store']);
Route::get('/association_employe_entreprise/{id}', [AssociationEmployeEntrepriseController::class, 'show']);
Route::put('/association_employe_entreprise/{id}', [AssociationEmployeEntrepriseController::class, 'update']);
Route::delete('/association_employe_entreprise/{id}', [AssociationEmployeEntrepriseController::class, 'destroy']);


use App\Http\Controllers\PrimeController;

Route::get('/primes', [PrimeController::class, 'index']);
Route::post('/primes', [PrimeController::class, 'store']);
Route::get('/primes/{id}', [PrimeController::class, 'show']);
Route::put('/primes/{id}', [PrimeController::class, 'update']);
Route::delete('/primes/{id}', [PrimeController::class, 'destroy']);

use App\Http\Controllers\AssociationPrimeEntrepriseController;

Route::get('/association_prime_entreprise', [AssociationPrimeEntrepriseController::class, 'index']);
Route::post('/association_prime_entreprise', [AssociationPrimeEntrepriseController::class, 'store']);
Route::get('/association_prime_entreprise/{id}', [AssociationPrimeEntrepriseController::class, 'show']);
Route::put('/association_prime_entreprise/{id}', [AssociationPrimeEntrepriseController::class, 'update']);
Route::delete('/association_prime_entreprise/{id}', [AssociationPrimeEntrepriseController::class, 'destroy']);


use App\Http\Controllers\AssociationMaterielEmployeController;

Route::get('/association_materiel_employe', [AssociationMaterielEmployeController::class, 'index']);
Route::post('/association_materiel_employe', [AssociationMaterielEmployeController::class, 'store']);
Route::get('/association_materiel_employe/{id}', [AssociationMaterielEmployeController::class, 'show']);
Route::put('/association_materiel_employe/{id}', [AssociationMaterielEmployeController::class, 'update']);
Route::delete('/association_materiel_employe/{id}', [AssociationMaterielEmployeController::class, 'destroy']);


use App\Http\Controllers\AssociationPrimeEmployeController;

Route::get('/association_prime_employe', [AssociationPrimeEmployeController::class, 'index']);
Route::post('/association_prime_employe', [AssociationPrimeEmployeController::class, 'store']);
Route::get('/association_prime_employe/{id}', [AssociationPrimeEmployeController::class, 'show']);
Route::put('/association_prime_employe/{id}', [AssociationPrimeEmployeController::class, 'update']);
Route::delete('/association_prime_employe/{id}', [AssociationPrimeEmployeController::class, 'destroy']);

use App\Http\Controllers\AssociationServiceEmployeController;

Route::get('/association_service_employe', [AssociationServiceEmployeController::class, 'index']);
Route::post('/association_service_employe', [AssociationServiceEmployeController::class, 'store']);
Route::get('/association_service_employe/{id}', [AssociationServiceEmployeController::class, 'show']);
Route::put('/association_service_employe/{id}', [AssociationServiceEmployeController::class, 'update']);
Route::delete('/association_service_employe/{id}', [AssociationServiceEmployeController::class, 'destroy']);


use App\Http\Controllers\AssociationServicePointageController;

Route::get('/association_service_pointage', [AssociationServicePointageController::class, 'index']);
Route::post('/association_service_pointage', [AssociationServicePointageController::class, 'store']);
Route::get('/association_service_pointage/{id}', [AssociationServicePointageController::class, 'show']);
Route::put('/association_service_pointage/{id}', [AssociationServicePointageController::class, 'update']);
Route::delete('/association_service_pointage/{id}', [AssociationServicePointageController::class, 'destroy']);


use App\Http\Controllers\CoordoneesController;

Route::get('/coordonees', [CoordoneesController::class, 'index']);
Route::post('/coordonees', [CoordoneesController::class, 'store']);
Route::get('/coordonees/{id}', [CoordoneesController::class, 'show']);
Route::put('/coordonees/{id}', [CoordoneesController::class, 'update']);
Route::delete('/coordonees/{id}', [CoordoneesController::class, 'destroy']);


use App\Http\Controllers\AssociationCoordoneesPolygonController;

Route::get('/association_coordonees_polygon', [AssociationCoordoneesPolygonController::class, 'index']);
Route::post('/association_coordonees_polygon', [AssociationCoordoneesPolygonController::class, 'store']);
Route::get('/association_coordonees_polygon/{id}', [AssociationCoordoneesPolygonController::class, 'show']);
Route::put('/association_coordonees_polygon/{id}', [AssociationCoordoneesPolygonController::class, 'update']);
Route::delete('/association_coordonees_polygon/{id}', [AssociationCoordoneesPolygonController::class, 'destroy']);


use App\Http\Controllers\AssociationPointageEmployeChantierController;

Route::get('/association_pointage_employe_chantier', [AssociationPointageEmployeChantierController::class, 'index']);
Route::post('/association_pointage_employe_chantier', [AssociationPointageEmployeChantierController::class, 'store']);
Route::get('/association_pointage_employe_chantier/{id}', [AssociationPointageEmployeChantierController::class, 'show']);
Route::put('/association_pointage_employe_chantier/{id}', [AssociationPointageEmployeChantierController::class, 'update']);
Route::delete('/association_pointage_employe_chantier/{id}', [AssociationPointageEmployeChantierController::class, 'destroy']);

use App\Http\Controllers\AssociationRisqueEmployeController;

Route::get('/association_risque_employe', [AssociationRisqueEmployeController::class, 'index']);
Route::post('/association_risque_employe', [AssociationRisqueEmployeController::class, 'store']);
Route::get('/association_risque_employe/{id}', [AssociationRisqueEmployeController::class, 'show']);
Route::put('/association_risque_employe/{id}', [AssociationRisqueEmployeController::class, 'update']);
Route::delete('/association_risque_employe/{id}', [AssociationRisqueEmployeController::class, 'destroy']);


use App\Http\Controllers\TimelineController;

Route::get('/timelines', [TimelineController::class, 'index']);
Route::post('/timelines', [TimelineController::class, 'store']);
Route::get('/timelines/{id}', [TimelineController::class, 'show']);
Route::put('/timelines/{id}', [TimelineController::class, 'update']);
Route::delete('/timelines/{id}', [TimelineController::class, 'destroy']);




use App\Http\Controllers\StageController;

Route::get('/stages', [StageController::class, 'index']);
Route::post('/stages', [StageController::class, 'store']);
Route::get('/stages/{id}', [StageController::class, 'show']);
Route::put('/stages/{id}', [StageController::class, 'update']);
Route::delete('/stages/{id}', [StageController::class, 'destroy']);









