<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\Controller;
use Framework\Response;
use App\Models\Contact;
use App\Models\Page;
use App\Services\MailchimpService;
use App\Models\Offer;

class Home extends Controller
{
    public function __construct(private Contact $model, private Offer $offer, private Page $page)
    {
    }

    public function index(): Response
    {
        $page = $this->page;
        $content = $page->getPageContent("/home");
        return $this->view("home/index.mvc.php", [
            "content" => $content,
        ]);
    }
    public function contentEndpoint(): Response
    {
        echo "HELLO";   
        exit;
        // $slug = $this->request->get['slug'];
        // $page = $this->page;
        // $content = $page->getPageContent($slug);
        // if (empty($content)) {
        //     $content = ["error" => "No Content Found"];
        // }
        // header("Content-Type: application/json");
        // echo json_encode($content);
        // exit;
    }

}
