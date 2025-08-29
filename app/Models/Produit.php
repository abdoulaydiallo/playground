<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Produit
 * 
 * @property int $id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string $nom
 * @property string|null $description
 * @property int $prix
 *
 * @package App\Models
 */
class Produit extends Model
{
	protected $table = 'produit';

	protected $casts = [
		'prix' => 'int'
	];

	protected $fillable = [
		'nom',
		'description',
		'prix'
	];
}
