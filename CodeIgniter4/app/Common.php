<?php

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;
use Config\Services;

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

function get_gravatar($email, $s = 80, $d = 'mp', $r = 'g')
{
    $url = 'https://www.gravatar.com/avatar/';
    $url .= md5(strtolower(trim($email)));
    $url .= "?s=$s&d=$d&r=$r";
    return $url;
}

function post_file(Entity $entity, $name, string $folder = null)
{
    if (!is_dir($path  = WRITEPATH . implode(DIRECTORY_SEPARATOR, ['uploads', $folder ?? $name, '']))) {
        mkdir($path, 0775, true);
    }
    $req = Services::request();
    $file = $req->getFile($name);
    if ($file && $file->isValid() && $file->move($path)) {
        if ($entity->{$name} && is_file($path . $entity->{$name})) {
            unlink($path . $entity->{$name});
        }
        $entity->{$name} = $file->getName();
    } else if ($req->getPost('_' . $name) === 'delete') {
        if ($entity->{$name} && is_file($path . $entity->{$name})) {
            unlink($path . $entity->{$name});
        }
        $entity->{$name} = null;
    }
}

/**
 * Handles CSV file uploads, validation, and storage.
 *
 * @param Entity $entity The entity to update.
 * @param string $inputName The 'name' attribute of the file input in the HTML form.
 * @param string $entityProperty The property/database column of the entity to store the filename in.
 * @param string $folder The subfolder within WRITEPATH/uploads.
 */
function post_csv(Entity $entity, string $inputName, string $entityProperty, string $folder = 'datasets')
{
    // Pastikan direktori upload ada, jika tidak buat baru
    if (!is_dir($path = WRITEPATH . implode(DIRECTORY_SEPARATOR, ['uploads', $folder, '']))) {
        mkdir($path, 0775, true);
    }

    $req = Services::request();
    $file = $req->getFile($inputName);

    // Periksa apakah file valid dan merupakan file CSV
    if ($file && $file->isValid() && !$file->hasMoved()) {
        if (strtolower($file->getClientExtension()) === 'csv') {
            // Gunakan nama acak untuk menghindari konflik nama file
            $newName = $file->getRandomName();
            if ($file->move($path, $newName)) {
                // Jika ada file lama, hapus file tersebut
                if ($entity->{$entityProperty} && is_file($path . $entity->{$entityProperty})) {
                    unlink($path . $entity->{$entityProperty});
                }
                // Update properti entity dengan nama file yang baru
                $entity->{$entityProperty} = $newName;
            }
        }
        // Jika file bukan CSV, kita abaikan (tidak ada error yang ditampilkan, tapi bisa ditambahkan jika perlu)
    } else if ($req->getPost('_' . $inputName) === 'delete') {
        // Menangani permintaan penghapusan file
        if ($entity->{$entityProperty} && is_file($path . $entity->{$entityProperty})) {
            unlink($path . $entity->{$entityProperty});
        }
        $entity->{$entityProperty} = null;
    }
}

function find_with_filter(\CodeIgniter\Model $model, int $length = 500)
{
    $req = Services::request();
    $page = intval($req->getGet('page'));
    $size = intval($req->getGet('size'));
    $offset = intval($req->getGet('offset'));
    if ($size === 0) $size = $length;
    else if ($size < 0) $size = 0;
    if ($offset === 0)
        $offset = max(0, $page - 1) * $size;
    // if ($offset > 0)
    $c = $model->countAllResults(false);
    // getting the C makes this easier to reverse
    $o = $c - ($offset + 1) - ($c % $size);
    $r = $model->findAll($size + min(0, $o), max(0, $o));
    $r = array_reverse($r);
    // generate pagination
    $_SERVER['pagination'] = [
        'page' => ($size == 0 ? 0 : floor($offset / $size)) + 1,
        'max' => isset($c) ? ceil($c / $size) : ceil((count($r) + 1) / $size),
        'certain' => isset($c),
    ];
    return $r;
}
