<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProduitCommande
 * 
 * @property int $id
 * @property int $quantite
 * @property int $prix_unitaire
 * @property int $produit_id
 * @property int $commande_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Commande $commande
 * @property Produit $produit
 *
 * @package App\Models
 */
class ProduitCommande extends Model
{
	protected $table = 'produit_commande';

	protected $casts = [
		'quantite' => 'int',
		'prix_unitaire' => 'int',
		'produit_id' => 'int',
		'commande_id' => 'int'
	];

	protected $fillable = [
		'quantite',
		'prix_unitaire',
		'produit_id',
		'commande_id'
	];

	public function commande()
	{
		return $this->belongsTo(Commande::class);
	}

	public function produit()
	{
		return $this->belongsTo(Produit::class);
	}
}
