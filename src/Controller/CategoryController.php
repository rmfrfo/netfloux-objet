<?php
declare(strict_types=1);

class CategoryController implements ControllerInterface
{
  private CategoryModel $categoryModel;
  public function __construct()
  {
    $this->categoryModel = new CategoryModel();
  }
  public function manage(): void
  {

  }
}