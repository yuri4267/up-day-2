<?php
declare(strict_types=1);

class Book
{
    public string $title;
    public string $author;
    private int $year;
    private int $pages;

    public function __construct(string $title, string $author, int $year, int $pages)
    {
        $this->title = $title;
        $this->author = $author;
        $this->year = $this->validateYear($year);
        $this->pages = $pages;
    }

    public function getInfo(): string
    {
        return sprintf("%s, %s, %d г., %d стр.", $this->title, $this->author, $this->year, $this->pages);
    }

    public function isThick(): bool
    {
        return $this->pages > 500;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function setYear(int $y): void
    {
        $this->year = $this->validateYear($y);
    }

    private function validateYear(int $y): int
    {
        return ($y < 1450 || $y > date("Y")) ? 0 : $y;
    }
}

$book1 = new Book("title1", "author1", 1666, 52);
$book2 = new Book("title2", "author2", 777, 777);
$book3 = new Book("title3", "author3", 2009, 777);

foreach ([$book1, $book2, $book3] as $book) {
    echo $book->getInfo();
    if ($book->isThick()) {
        echo " — объёмное издание";
    }
    echo PHP_EOL;
}