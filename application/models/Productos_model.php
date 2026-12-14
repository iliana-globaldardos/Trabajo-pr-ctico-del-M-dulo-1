<?php 
class Productos_model extends CI_Model {
    public function mostrar_productos (){
        $this->db->order_by('id', 'DESC'); 
        /*db es de autoload.php: $autoload['libraries'] = array('database' , 'session');*/
        /*es como hacer una query en mysql sin manipular de forma directa la BD -
        Libreria de acceso a la base de datos*/
        /*PEDIRLE AYUDA A LA IA CON RESPECTO A LA SINTAXIS DE CODEIGNAITER*/
        return $this->db->get('productos')->result();
    }

    public function insertar ($datos){
            return $this->db->insert('productos', $datos);
            /*es un INSERT de mysql pero a traves de la libreria de acceso a la BD*/
    }
}
