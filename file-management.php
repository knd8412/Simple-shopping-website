<?php
    class FileManagement{
        public static function upload($file,$destination = ""){
              $fileName = $file['name'];
              $fileExtention = substr($fileName,stripos($fileName,"."));
              $oldPath = $file['tmp_name'];

              if(!file_exists("uploads")){
                  mkdir("uploads");
              }
              if(!file_exists("uploads/".date('y-m-d'))){
                  mkdir("uploads/".date('y-m-d'));
              }
              if($destination == ""){
                  $destination = "uploads/" . date('y-m-d') ."/" . date("h-i-s") . $fileExtention;
              }
              move_uploaded_file($oldPath,$destination);
              return $destination;

          }
        public static function delete($path){
            if(file_exists($path)){
                return unlink($path);
            }
            else{
                return "-1";
            }
        }
    }
