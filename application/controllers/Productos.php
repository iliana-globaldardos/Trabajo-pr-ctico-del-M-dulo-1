<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Productos extends CI_Controller {
    /*Cuando se haga una consulta a este controlador, se van a cargar esos datos:
    -el modelo ya armado (productos_model) y la libreria de form*/    
    public function __construct(){
        parent::__construct();
        $this->load->model('Productos_model');
        $this->load->library('form_validation');
    }

    /* El controlador que se activara al entrar a la ruta de este controlador */
    public function index (){
        //Busco los prouctos
        //Los guardo en una variable llamada datos con la propiedad productos
        $datos['productos'] = $this->Productos_model->mostrar_productos();
        //Cuando se carga la vista accese de la info guardada en la variable a traves del modelo: Productos_model
        $this->load->view('productos_vista', $datos);
    }

     //Se va a ejecutar cuando se haga un post /usuarios/guardar
    public function guardar (){
        //Este metodo se activa cuando se envia el formulario
        //Validacion de reglas - Se las pedimos a la IA - por ej, el precio y stock mayor a 0 
        $this->form_validation->set_rules('titulo', 'titulo', 'required|trim|max_length[250]');
                                          /*campo, label, rules*/  
        $this->form_validation->set_rules('autor', 'autor', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('precio', 'precio', 'required');
        $this->form_validation->set_rules('stock', 'stock', 'required');
        $this->form_validation->set_rules('codigo_isbn', 'codigo_isbn', 'required|trim|max_length[13]');

        /* Si algun campo falla mostramos la vista index */
        if($this->form_validation->run() === false){
            $this->index();
            return;
        }

        $nuevo_producto = array(
            'titulo' => $this->input->post('titulo', TRUE),
            'autor' => $this->input->post('autor', TRUE),
            'precio' => $this->input->post('precio', TRUE),
            'stock' => $this->input->post('stock', TRUE),
            'codigo_isbn' => $this->input->post('codigo_isbn', TRUE)
        );

        $this->Productos_model->insertar($nuevo_producto);

        $this->session->set_flashdata('mensaje', 'producto añadido correctamente.');
        redirect('productos');
        
    }
}

