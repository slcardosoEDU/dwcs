<?php

class Producto
{
    private int $id;
    private string $nombre;
    private string $descripcion;
    private float $precio;

    public function __construct(int $id, string $nombre, string $descripcion, float $precio)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
    }

    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nombre
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set the value of nombre
     *
     * @return  self
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get the value of descripcion
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set the value of descripcion
     *
     * @return  self
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    /**
     * Get the value of precio
     */
    public function getPrecio()
    {
        return $this->precio;
    }

    /**
     * Set the value of precio
     *
     * @return  self
     */
    public function setPrecio($precio)
    {
        $this->precio = $precio;

        return $this;
    }

    /**
     * Devuelve un producto en base a los valores de un array con las claves: id, nombre, descripcion, precio.
     */
    public static function fromArray(array $arrayProd): Producto
    {
        return new Producto($arrayProd['id_producto'], $arrayProd['nombre'], $arrayProd['descripcion'], $arrayProd['precio']);
    }

    /**
     * Devuelve el producto con sus propiedades en un array.
     */
    public function getArray(): array
    {
        return [
            'id_producto' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio' => $this->precio
        ];
    }
}
