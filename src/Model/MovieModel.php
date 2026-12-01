<?php
declare(strict_types=1);
class MovieModel extends Model
{
  protected string $table = 'movie';
  private array $movies = [];
}
