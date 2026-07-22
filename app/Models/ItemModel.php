<?php
namespace App\Models;
use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'nama_barang', 'deskripsi', 'gambar'];
    protected $returnType = 'array';
}