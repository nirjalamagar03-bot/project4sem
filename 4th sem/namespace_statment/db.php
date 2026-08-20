<?php
//solves the code with a unique address so we declare namespace at the top php file using namespace keyword
namespace Myapp\namespace_statment;
function connect(){
    return "db connection established";
}
class Connection{
    public function open(){
        return 'opening db connection';
    }
}
