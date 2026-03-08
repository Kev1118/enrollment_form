<?php 

    class _404
    {
        use Controller;

        public function index($a = '')
        {
            return $this->view(404);
        }
    }

