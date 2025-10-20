<?php

namespace App\Controller;
use App\Entity\Author;
use App\Form\AuthorType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

final class AuthorController extends AbstractController
{
//afficher le nom de l'auteur
    #[Route('/showAuthor/{name}', name: 'author_name')]
    public function showAuthor($name): Response
    {
        return $this->render('author/show.html.twig', [
            'author_name' => $name,
        ]);
    }


    //afficher la liste des auteurs
    #[Route('/authorsList', name: 'author_list')]
      public function list(EntityManagerInterface $em): Response
    {
       $authors = $em->getRepository(Author::class)->findAll();
        return $this->render('author/list.html.twig', [
          'authorsList' => $authors,
        ]);
    }

    //search author by id
    public function searchById($id){
        foreach($this->authors as $author){
            if($author['id']==$id){
                return $author;
            }
        }
        return null;
    }
    //afficher le nom de l'auteur
    //#[Route('/authorDetails /{id}', name: 'author_details')]
    ///public function authorDetails ($id): Response
   // {   
      //  $auth=$this->searchById($id);

       // return $this->render('author/showAuthor.html.twig', [
           // 'author'=>$this->authors[$id-1]
        //   'author'=>$auth
            
   //     //]);
   // }

    #[Route('/authorDetails/{id}', name: 'author_details')]
public function authorDetails($id, EntityManagerInterface $em): Response
{
   
    $author = $em->getRepository(Author::class)->find($id);

   
    if (!$author) {
        throw $this->createNotFoundException('Auteur non trouvé.');
    }

   
    return $this->render('author/showAuthor.html.twig', [
        'author' => $author,
    ]);
}

    //ajout statique
     #[Route('/add', name: 'author_add')]
    public function addAuthor(EntityManagerInterface $em): Response
    {
        $author = new Author();
        $author->setUsername('abou elkasem echebbi');
        $author->setEmail('kassem@gmail.com');
        $author->setNbBook(20);

        $em->persist($author);
        $em->flush();

        return $this->redirectToRoute('author_list');
    }
    
    //ajout dynamique 
 #[Route('/insert', name: 'author_insert')]
    public function insertAuthor(EntityManagerInterface $em, Request $request): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($author);
            $em->flush();

            return $this->redirectToRoute('author_list');
        }

        return $this->render('author/form.html.twig', [
            'authorForm' => $form->createView(),
        ]);
    }
#[Route('/author/edit/{id}', name: 'author_edit')]
    public function editAuthor($id, Request $request, EntityManagerInterface $em): Response
    {
        $author = $em->getRepository(Author::class)->find($id);
        if (!$author) {
            throw $this->createNotFoundException('Auteur non trouvé.');
        }

        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('author_list');
        }

        return $this->render('author/form.html.twig', [
            'authorForm' => $form->createView(),
        ]);
    }
    
     #[Route('/author/delete/{id}', name: 'author_delete')]
    public function deleteAuthor($id, EntityManagerInterface $em): Response
    {
        $author = $em->getRepository(Author::class)->find($id);
        if (!$author) {
            throw $this->createNotFoundException('Auteur non trouvé.');
        }

        $em->remove($author);
        $em->flush();

        return $this->redirectToRoute('author_list');
    }
    
}

       
       

       
          
    
            
       
    

    

