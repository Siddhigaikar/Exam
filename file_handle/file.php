<?php
$demo="file.txt";
function reading($demo){
    if(file_exists($demo)){
        $data=file_get_contents($demo);
        echo nl2br($data);
    }
}
//reading($demo);

function writing($demo,$id,$name,$sal){
    $data="$id:$name:$sal";
    file_put_contents($demo,$data);
    echo $data;
}
//writing($demo,1,"Tom",12300);

function append($demo,$id,$name,$sal){
    $data="\n$id:$name:$sal";
    file_put_contents($demo,$data,FILE_APPEND);
    echo $data;
}

//append($demo,2,"Jerry",2400);

function delete($demo){
    if(file_exists($demo)){
        unlink($demo);
        echo " File Deleted";
    }else{
        echo " File not found";
    }
}

delete($demo);
?>