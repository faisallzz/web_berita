<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
        protected $fillable = ['user_id', 'category_id', 'title', 'slug', 'content', 'image'];
    
        // relasi many to one ke model User
        public function user()
        {
            return $this->belongsTo(User::class);
        }
    
        // relasi many to one ke model Category
        public function category()
        {
            return $this->belongsTo(Category::class);
        }

        // relasi many to many ke model Tag
        public function tags()
        {
            return $this->belongsToMany(Tag::class);
        }
}
