<?php
namespace App\Models;
use CodeIgniter\Model;
use App\Entities\Dataset;

class MDataset extends Model
{
    protected $table            = 'dataset';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = '\App\Entities\Dataset';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['file_name','file','url','is_active'];

    public function processWeb($id)
    {
        if ($id === null) {
            $item = (new Dataset($_POST));
            post_csv($item, 'csv_file', 'file', 'datasets');

            if ($item->file) {
                $item->url = WRITEPATH . implode(DIRECTORY_SEPARATOR, ['uploads', 'datasets', $item->file]);
            }

            $id = $this->insert($item);
            return $id;
        } else if ($item = $this->find($id)) {
            /** @var User $item */
            $item->fill($_POST);
            post_csv($item, 'csv_file', 'file', 'datasets');

            if ($item->hasChanged('file')) {
                if ($item->file) {
                    // File baru diunggah, perbarui URL.
                    $item->url = WRITEPATH . implode(DIRECTORY_SEPARATOR, ['uploads', 'datasets', '']) . $item->file;
                } else {
                    // File dihapus, kosongkan URL.
                    $item->url = null;
                }
            }

            
            if ($item->hasChanged()) {
                $this->save($item);
            }
            return $id;
        }
        return false;
    }
}