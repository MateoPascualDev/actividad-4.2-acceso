<?php
class Recurso extends Model
{
    protected $fillable = ['user_id', 'titulo', 'descripcion'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}