<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Article
 * 
 * @property int $id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string $nom
 * @property int $prix_vente
 * @property string $slug
 *
 * @package App\Models
 */
class Article extends Model
{
	protected $table = 'article';

	protected $casts = [
		'prix_vente' => 'int'
	];

	protected $fillable = [
		'nom',
		'prix_vente',
		'slug'
	];
}
