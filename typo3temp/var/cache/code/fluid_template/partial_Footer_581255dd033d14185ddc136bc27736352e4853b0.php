<?php

class partial_Footer_581255dd033d14185ddc136bc27736352e4853b0 extends \TYPO3Fluid\Fluid\Core\Compiler\AbstractCompiledTemplate {

public function getLayoutName(\TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface $renderingContext) {
$self = $this;
return (string) '';
}
public function hasLayout() {
return FALSE;
}
public function addCompiledNamespaces(\TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface $renderingContext) {
$renderingContext->getViewHelperResolver()->addNamespaces(array (
  'core' => 
  array (
    0 => 'TYPO3\\CMS\\Core\\ViewHelpers',
  ),
  'f' => 
  array (
    0 => 'TYPO3Fluid\\Fluid\\ViewHelpers',
    1 => 'TYPO3\\CMS\\Fluid\\ViewHelpers',
  ),
  'formvh' => 
  array (
    0 => 'TYPO3\\CMS\\Form\\ViewHelpers',
  ),
));
}

/**
 * Main Render function
 */
public function render(\TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface $renderingContext) {
$self = $this;

return '
<footer id="contact">
  <div>
    <div class="row">
      <div class="col-md-6">
        <div class="row mt-4 px-4">
          <div class="col-md-6">
            <h2 class="text-light text-start">Quick Links</h2>
            <ul
              class="list-unstyled text-white"
              style="gap: 12px; text-align: left; margin-left: 100px;"
            >
              <li><a href="/about">About Mhab</a></li>
              <li><a href="/programs">Academic Programs</a></li>
              <li><a href="/student-life">Mhab Life</a></li>
              <li><a href="/news">News & Events</a></li>
              <li><a href="/alumni">Sponsors</a></li>
            </ul>
          </div>
          <div class="col-md-6">
            <h2 class="text-light text-start">Contact Us</h2>
            <ul
              class="list-unstyled text-white"
              style="gap: 12px; text-align: left; margin-left: 100px;"
            >
              <li><a href="tel:+250788123456">+250 732565233</a></li>
              <li><a href="mailto:info@rca.ac.rw">mhab@gmail.com</a></li>
              <li><a href="/careers">Career Opportunities</a></li>
              <li><a href="/partnerships"> Partner with us</a></li>
              <li><a href="/support">Technical Support</a></li>
              <li><a href="/visit">Visit mhab</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-6">
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 text-center text-white">
        <p>Copyright © 2024 Rwanda Coding Academy. All rights reserved</p>
      </div>
    </div>
  </div>
</footer>
';
}


}
#