<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class BookController extends AbstractController
{
   
#[Route('/list', name: 'book_list', methods: ['GET'])]
public function list(BookRepository $bookRepository): Response
{
    
    $books = $bookRepository->findAll();

   
    $publishedBooks = array_filter($books, fn($book) => $book->isPublished());

   
    $countPublished = count(array_filter($books, fn($book) => $book->isPublished()));
    $countUnpublished = count($books) - $countPublished;

    return $this->render('book/listBook.html.twig', [
        'books' => $publishedBooks,
        'countPublished' => $countPublished,
        'countUnpublished' => $countUnpublished,
    ]);
}

#[Route('/new', name: 'book_new', methods: ['GET','POST'])]
public function new(Request $request, EntityManagerInterface $em): Response
{
    $book = new Book();
    $book->setPublished(true); 

    $form = $this->createForm(BookType::class, $book);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        
        $author = $book->getAuthor();
        $author->setNbBooks($author->getNbBooks() + 1);

        $em->persist($book);
        $em->flush();

        $this->addFlash('success', 'Livre ajouté avec succès !');

        return $this->redirectToRoute('Book_list');
    }

    return $this->render('book/formBook.html.twig', [
        'book' => $book,
        'form' => $form->createView(),
    ]);
}

#[Route('/{id}/edit', name: 'book_edit', methods: ['GET', 'POST'])]
public function edit(Request $request, Book $book, EntityManagerInterface $em): Response
{
   
    $form = $this->createForm(BookType::class, $book);
    $form->handleRequest($request);

  
    if ($form->isSubmitted() && $form->isValid()) {
      

        $em->flush(); 

       
        $this->addFlash('success', sprintf('Le livre "%s" a été modifié avec succès !', $book->getTitle()));

        
        return $this->redirectToRoute('book_list');
    }

   
    return $this->render('book/formBook.html.twig', [
        'form' => $form->createView(),
        'book' => $book, 
    ]);
}
#[Route('/{id}/delete', name: 'book_delete', methods: ['GET'])]
public function delete(Book $book, EntityManagerInterface $em): Response
{
    $author = $book->getAuthor(); 
    $em->remove($book);
    $em->flush();

    
    $author->setNbBooks(max(0, $author->getNbBooks() - 1));
    $em->flush();

    $this->addFlash('success', sprintf('Le livre "%s" a été supprimé.', $book->getTitle()));

    return $this->redirectToRoute('book_list');
}

#[Route('/authors/delete-empty', name: 'author_delete_empty', methods: ['GET'])]
public function deleteEmptyAuthors(EntityManagerInterface $em, AuthorRepository $authorRepository): Response
{
    $authors = $authorRepository->findAll();

    foreach ($authors as $author) {
        if ($author->getNbBooks() === 0) {
            $em->remove($author);
        }
    }

    $em->flush();

    $this->addFlash('success', 'Tous les auteurs sans livres ont été supprimés.');

    return $this->redirectToRoute('book_list');
}



#[Route('/{id}', name: 'book_show', methods: ['GET'])]
public function show(int $id, BookRepository $bookRepository): Response
{
   
    $book = $bookRepository->find($id);

    if (!$book) {
        throw $this->createNotFoundException('Le livre demandé n\'existe pas.');
    }

    return $this->render('book/show.html.twig', [
        'book' => $book,
    ]);
}


}




