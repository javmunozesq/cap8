<?php
// src/Controller/Ejemplo1.php
namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class Ejemplo1 extends AbstractController{
    /**
     * @Route("/hola", name="hola")
     */
    public function home(){
        return new Response('<html><body>Hola</body></html>');
    }
	/**
     * @Route("/producto/{num1}/{num2}", name="producto")
     */
	public function producto($num1, $num2){
		$producto = $num1 * $num2;
		return new Response("<html><body> " . $producto . "</body></html>");
	}
	/**
     * @Route("/defecto1/{num}", name="defecto1")
     */
	public function defecto1($num = 3){		
		return new Response("<html><body> " . $num . "</body></html>");
	}
	/**
     * @Route("/defecto2/{num?4}", name="defecto2")
     */
	public function defecto2($num){		
		return new Response("<html><body> " . $num . "</body></html>");
	}
	
	
	/**
     * @Route("/cuadrado/{num}", name="cuadrado")
     */
	public function cuadrado($num){
		return $this->redirectToRoute('producto', array('num1' => $num, 'num2' => $num));
	}
	/**
	* @Route("/testRequest", name = "testRequest")
	*/
	public function testRequest(Request $request){
		$ip = $request->getClientIp();
		return new Response(
            '<html><body>IP: '.$ip.'</body></html>'
        );
	}
	/**
	* @Route("/sesion1", name = "sesion1")
	*/
	public function sesion1(SessionInterface $session){
		$session->set("variable", 100);
		return $this->redirectToRoute('sesion2');
	}
	/**
	* @Route("/sesion2", name = "sesion2")
	*/
	public function sesion2(SessionInterface $session){
		$var = $session->get("variable");
		return new Response('<html><body>'.$var.'</body></html>'
        );
	}

	/**
	 * @Route("/suma-ajax", name="suma_ajax")
	 */
	public function sumaAjax(){
		return $this->render('suma_ajax.html.twig');
	}

	/**
	 * @Route("/suma-ajax/calc", name="suma_ajax_calc", methods={"POST"})
	 */
	public function sumaAjaxCalc(Request $request){
		$a = $request->request->get('a');
		$b = $request->request->get('b');

		if (!is_numeric($a) || !is_numeric($b)){
			return new JsonResponse(['success' => false, 'error' => 'Valores no numéricos'], 400);
		}

		$sum = 0 + $a + $b; // fuerza conversión numérica
		return new JsonResponse(['success' => true, 'sum' => $sum]);
	}

}