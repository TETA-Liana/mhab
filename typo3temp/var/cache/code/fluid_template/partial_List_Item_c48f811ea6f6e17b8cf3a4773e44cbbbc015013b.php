<?php

class partial_List_Item_c48f811ea6f6e17b8cf3a4773e44cbbbc015013b extends \TYPO3Fluid\Fluid\Core\Compiler\AbstractCompiledTemplate {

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
  'n' => 
  array (
    0 => 'GeorgRinger\\News\\ViewHelpers',
  ),
));
}

/**
 * Main Render function
 */
public function render(\TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface $renderingContext) {
$self = $this;
$output0 = '';

$output0 .= '
  <!--
	=====================
		Partials/List/Item.html
-->
  <div
    class="article news-card"
    itemscope="itemscope"
    itemtype="https://schema.org/Article"
  >
    ';
// Rendering ViewHelper GeorgRinger\News\ViewHelpers\ExcludeDisplayedNewsViewHelper
$renderChildrenClosure2 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments1 = array();
$arguments1['newsItem'] = NULL;
$array3 = array (
);$arguments1['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array3);

$output0 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [GeorgRinger\News\ViewHelpers\ExcludeDisplayedNewsViewHelper::renderStatic($arguments1, $renderChildrenClosure2, $renderingContext)]);

$output0 .= '

    <!-- media preview element -->
    ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure5 = function() use ($renderingContext, $self) {
$output9 = '';

$output9 .= '
      <div class="news-img-wrap-landing">
        ';
// Rendering ViewHelper GeorgRinger\News\ViewHelpers\LinkViewHelper
$renderChildrenClosure11 = function() use ($renderingContext, $self) {
$output15 = '';

$output15 .= '
          ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\AliasViewHelper
$renderChildrenClosure17 = function() use ($renderingContext, $self) {
$output20 = '';

$output20 .= '
            ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\ImageViewHelper
$renderChildrenClosure22 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments21 = array();
$arguments21['additionalAttributes'] = NULL;
$arguments21['data'] = NULL;
$arguments21['aria'] = NULL;
$arguments21['class'] = NULL;
$arguments21['dir'] = NULL;
$arguments21['id'] = NULL;
$arguments21['lang'] = NULL;
$arguments21['style'] = NULL;
$arguments21['title'] = NULL;
$arguments21['accesskey'] = NULL;
$arguments21['tabindex'] = NULL;
$arguments21['onclick'] = NULL;
$arguments21['alt'] = NULL;
$arguments21['ismap'] = NULL;
$arguments21['longdesc'] = NULL;
$arguments21['usemap'] = NULL;
$arguments21['loading'] = NULL;
$arguments21['decoding'] = NULL;
$arguments21['src'] = '';
$arguments21['treatIdAsReference'] = false;
$arguments21['image'] = NULL;
$arguments21['crop'] = NULL;
$arguments21['cropVariant'] = 'default';
$arguments21['fileExtension'] = NULL;
$arguments21['width'] = NULL;
$arguments21['height'] = NULL;
$arguments21['minWidth'] = NULL;
$arguments21['minHeight'] = NULL;
$arguments21['maxWidth'] = NULL;
$arguments21['maxHeight'] = NULL;
$arguments21['absolute'] = false;
$array23 = array (
);$arguments21['image'] = $renderingContext->getVariableProvider()->getByPath('mediaElement', $array23);
$array24 = array (
);$arguments21['title'] = $renderingContext->getVariableProvider()->getByPath('mediaElement.originalResource.title', $array24);
$array25 = array (
);$arguments21['alt'] = $renderingContext->getVariableProvider()->getByPath('mediaElement.originalResource.alternative', $array25);
$array26 = array (
);$arguments21['loading'] = $renderingContext->getVariableProvider()->getByPath('settings.list.media.image.lazyLoading', $array26);
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure28 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments27 = array();
$arguments27['then'] = NULL;
$arguments27['else'] = NULL;
$arguments27['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array29 = array();
$array30 = array (
);$array29['0'] = $renderingContext->getVariableProvider()->getByPath('settings.media.maxWidth', $array30);

$expression31 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments27['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression31(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array29)
					),
					$renderingContext
				);
$array32 = array (
);$arguments27['then'] = $renderingContext->getVariableProvider()->getByPath('settings.media.maxWidth', $array32);
$array33 = array (
);$arguments27['else'] = $renderingContext->getVariableProvider()->getByPath('settings.list.media.image.maxWidth', $array33);
$arguments21['maxWidth'] = TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments27, $renderChildrenClosure28, $renderingContext);
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure35 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments34 = array();
$arguments34['then'] = NULL;
$arguments34['else'] = NULL;
$arguments34['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array36 = array();
$array37 = array (
);$array36['0'] = $renderingContext->getVariableProvider()->getByPath('settings.media.maxHeight', $array37);

$expression38 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments34['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression38(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array36)
					),
					$renderingContext
				);
$array39 = array (
);$arguments34['then'] = $renderingContext->getVariableProvider()->getByPath('settings.media.maxHeight', $array39);
$array40 = array (
);$arguments34['else'] = $renderingContext->getVariableProvider()->getByPath('settings.list.media.image.maxHeight', $array40);
$arguments21['maxHeight'] = TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments34, $renderChildrenClosure35, $renderingContext);

$output20 .= TYPO3\CMS\Fluid\ViewHelpers\ImageViewHelper::renderStatic($arguments21, $renderChildrenClosure22, $renderingContext);

$output20 .= '
          ';
return $output20;
};
$arguments16 = array();
$arguments16['map'] = NULL;
// Rendering Array
$array18 = array();
$array19 = array (
);$array18['mediaElement'] = $renderingContext->getVariableProvider()->getByPath('newsItem.mediaPreviews.0', $array19);
$arguments16['map'] = $array18;

$output15 .= TYPO3Fluid\Fluid\ViewHelpers\AliasViewHelper::renderStatic($arguments16, $renderChildrenClosure17, $renderingContext);

$output15 .= '
        ';
return $output15;
};
$arguments10 = array();
$arguments10['additionalAttributes'] = NULL;
$arguments10['data'] = NULL;
$arguments10['aria'] = NULL;
$arguments10['class'] = NULL;
$arguments10['dir'] = NULL;
$arguments10['id'] = NULL;
$arguments10['lang'] = NULL;
$arguments10['style'] = NULL;
$arguments10['title'] = NULL;
$arguments10['accesskey'] = NULL;
$arguments10['tabindex'] = NULL;
$arguments10['onclick'] = NULL;
$arguments10['newsItem'] = NULL;
$arguments10['settings'] = array (
);
$arguments10['uriOnly'] = false;
$arguments10['configuration'] = array (
);
$arguments10['content'] = '';
$arguments10['section'] = NULL;
$array12 = array (
);$arguments10['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array12);
$array13 = array (
);$arguments10['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array13);
$array14 = array (
);$arguments10['title'] = $renderingContext->getVariableProvider()->getByPath('newsItem.title', $array14);

$output9 .= GeorgRinger\News\ViewHelpers\LinkViewHelper::renderStatic($arguments10, $renderChildrenClosure11, $renderingContext);

$output9 .= '
      </div>
    ';
return $output9;
};
$arguments4 = array();
$arguments4['then'] = NULL;
$arguments4['else'] = NULL;
$arguments4['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array6 = array();
$array7 = array (
);$array6['0'] = $renderingContext->getVariableProvider()->getByPath('newsItem.mediaPreviews', $array7);

$expression8 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments4['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression8(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array6)
					),
					$renderingContext
				);
$arguments4['__thenClosure'] = $renderChildrenClosure5;

$output0 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments4, $renderChildrenClosure5, $renderingContext);

$output0 .= '

    <div class="news-content">
      <!-- date -->
      <div class="news-date">
        <time
          datetime="';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\DateViewHelper
$renderChildrenClosure42 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments41 = array();
$arguments41['date'] = NULL;
$arguments41['format'] = '';
$arguments41['base'] = NULL;
$array43 = array (
);$arguments41['date'] = $renderingContext->getVariableProvider()->getByPath('newsItem.datetime', $array43);
$arguments41['format'] = 'Y-m-d';
$renderChildrenClosure42 = ($arguments41['date'] !== null) ? function() use ($arguments41) { return $arguments41['date']; } : $renderChildrenClosure42;
$output0 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [TYPO3\CMS\Fluid\ViewHelpers\Format\DateViewHelper::renderStatic($arguments41, $renderChildrenClosure42, $renderingContext)]);

$output0 .= '"
        >
          ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\DateViewHelper
$renderChildrenClosure45 = function() use ($renderingContext, $self) {
$array46 = array (
);return $renderingContext->getVariableProvider()->getByPath('newsItem.datetime', $array46);
};
$arguments44 = array();
$arguments44['date'] = NULL;
$arguments44['format'] = '';
$arguments44['base'] = NULL;
$arguments44['format'] = 'l, d F, Y';
$renderChildrenClosure45 = ($arguments44['date'] !== null) ? function() use ($arguments44) { return $arguments44['date']; } : $renderChildrenClosure45;
$output0 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [TYPO3\CMS\Fluid\ViewHelpers\Format\DateViewHelper::renderStatic($arguments44, $renderChildrenClosure45, $renderingContext)]);

$output0 .= '
        </time>
      </div>

      <!-- header -->
      <h3 class="news-title">
        ';
// Rendering ViewHelper GeorgRinger\News\ViewHelpers\LinkViewHelper
$renderChildrenClosure48 = function() use ($renderingContext, $self) {
$output52 = '';

$output52 .= '
          <span>';
$array53 = array (
);
$output52 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [$renderingContext->getVariableProvider()->getByPath('newsItem.title', $array53)]);

$output52 .= '</span>
        ';
return $output52;
};
$arguments47 = array();
$arguments47['additionalAttributes'] = NULL;
$arguments47['data'] = NULL;
$arguments47['aria'] = NULL;
$arguments47['class'] = NULL;
$arguments47['dir'] = NULL;
$arguments47['id'] = NULL;
$arguments47['lang'] = NULL;
$arguments47['style'] = NULL;
$arguments47['title'] = NULL;
$arguments47['accesskey'] = NULL;
$arguments47['tabindex'] = NULL;
$arguments47['onclick'] = NULL;
$arguments47['newsItem'] = NULL;
$arguments47['settings'] = array (
);
$arguments47['uriOnly'] = false;
$arguments47['configuration'] = array (
);
$arguments47['content'] = '';
$arguments47['section'] = NULL;
$array49 = array (
);$arguments47['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array49);
$array50 = array (
);$arguments47['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array50);
$array51 = array (
);$arguments47['title'] = $renderingContext->getVariableProvider()->getByPath('newsItem.title', $array51);

$output0 .= GeorgRinger\News\ViewHelpers\LinkViewHelper::renderStatic($arguments47, $renderChildrenClosure48, $renderingContext);

$output0 .= '
      </h3>

      <!-- teaser -->
      <div class="news-teaser">
        ';
// Rendering ViewHelper GeorgRinger\News\ViewHelpers\RemoveMediaTagsViewHelper
$renderChildrenClosure55 = function() use ($renderingContext, $self) {
$output56 = '';

$output56 .= '
          ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure58 = function() use ($renderingContext, $self) {
$output78 = '';

$output78 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ThenViewHelper
$renderChildrenClosure80 = function() use ($renderingContext, $self) {
$output81 = '';

$output81 .= '
              ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\HtmlViewHelper
$renderChildrenClosure83 = function() use ($renderingContext, $self) {
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\CropViewHelper
$renderChildrenClosure85 = function() use ($renderingContext, $self) {
$array88 = array (
);return $renderingContext->getVariableProvider()->getByPath('newsItem.teaser', $array88);
};
$arguments84 = array();
$arguments84['maxCharacters'] = NULL;
$arguments84['append'] = '&hellip;';
$arguments84['respectWordBoundaries'] = true;
$arguments84['respectHtml'] = true;
$arguments84['maxCharacters'] = 150;
// Rendering Boolean node
// Rendering Array
$array86 = array();
$array86['0'] = 1;

$expression87 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments84['respectWordBoundaries'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression87(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array86)
					),
					$renderingContext
				);
return TYPO3\CMS\Fluid\ViewHelpers\Format\CropViewHelper::renderStatic($arguments84, $renderChildrenClosure85, $renderingContext);
};
$arguments82 = array();
$arguments82['parseFuncTSPath'] = 'lib.parseFunc_RTE';

$output81 .= TYPO3\CMS\Fluid\ViewHelpers\Format\HtmlViewHelper::renderStatic($arguments82, $renderChildrenClosure83, $renderingContext);

$output81 .= '
            ';
return $output81;
};
$arguments79 = array();

$output78 .= '';

$output78 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ElseViewHelper
$renderChildrenClosure90 = function() use ($renderingContext, $self) {
$output91 = '';

$output91 .= '
              ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\HtmlViewHelper
$renderChildrenClosure93 = function() use ($renderingContext, $self) {
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\CropViewHelper
$renderChildrenClosure95 = function() use ($renderingContext, $self) {
$array98 = array (
);return $renderingContext->getVariableProvider()->getByPath('newsItem.bodytext', $array98);
};
$arguments94 = array();
$arguments94['maxCharacters'] = NULL;
$arguments94['append'] = '&hellip;';
$arguments94['respectWordBoundaries'] = true;
$arguments94['respectHtml'] = true;
$arguments94['maxCharacters'] = 150;
// Rendering Boolean node
// Rendering Array
$array96 = array();
$array96['0'] = 1;

$expression97 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments94['respectWordBoundaries'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression97(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array96)
					),
					$renderingContext
				);
return TYPO3\CMS\Fluid\ViewHelpers\Format\CropViewHelper::renderStatic($arguments94, $renderChildrenClosure95, $renderingContext);
};
$arguments92 = array();
$arguments92['parseFuncTSPath'] = 'lib.parseFunc_RTE';

$output91 .= TYPO3\CMS\Fluid\ViewHelpers\Format\HtmlViewHelper::renderStatic($arguments92, $renderChildrenClosure93, $renderingContext);

$output91 .= '
            ';
return $output91;
};
$arguments89 = array();
$arguments89['if'] = NULL;

$output78 .= '';

$output78 .= '
          ';
return $output78;
};
$arguments57 = array();
$arguments57['then'] = NULL;
$arguments57['else'] = NULL;
$arguments57['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array75 = array();
$array76 = array (
);$array75['0'] = $renderingContext->getVariableProvider()->getByPath('newsItem.teaser', $array76);

$expression77 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments57['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression77(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array75)
					),
					$renderingContext
				);
$arguments57['__thenClosure'] = function() use ($renderingContext, $self) {
$output59 = '';

$output59 .= '
              ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\HtmlViewHelper
$renderChildrenClosure61 = function() use ($renderingContext, $self) {
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\CropViewHelper
$renderChildrenClosure63 = function() use ($renderingContext, $self) {
$array66 = array (
);return $renderingContext->getVariableProvider()->getByPath('newsItem.teaser', $array66);
};
$arguments62 = array();
$arguments62['maxCharacters'] = NULL;
$arguments62['append'] = '&hellip;';
$arguments62['respectWordBoundaries'] = true;
$arguments62['respectHtml'] = true;
$arguments62['maxCharacters'] = 150;
// Rendering Boolean node
// Rendering Array
$array64 = array();
$array64['0'] = 1;

$expression65 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments62['respectWordBoundaries'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression65(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array64)
					),
					$renderingContext
				);
return TYPO3\CMS\Fluid\ViewHelpers\Format\CropViewHelper::renderStatic($arguments62, $renderChildrenClosure63, $renderingContext);
};
$arguments60 = array();
$arguments60['parseFuncTSPath'] = 'lib.parseFunc_RTE';

$output59 .= TYPO3\CMS\Fluid\ViewHelpers\Format\HtmlViewHelper::renderStatic($arguments60, $renderChildrenClosure61, $renderingContext);

$output59 .= '
            ';
return $output59;
};
$arguments57['__elseClosures'][] = function() use ($renderingContext, $self) {
$output67 = '';

$output67 .= '
              ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\HtmlViewHelper
$renderChildrenClosure69 = function() use ($renderingContext, $self) {
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\Format\CropViewHelper
$renderChildrenClosure71 = function() use ($renderingContext, $self) {
$array74 = array (
);return $renderingContext->getVariableProvider()->getByPath('newsItem.bodytext', $array74);
};
$arguments70 = array();
$arguments70['maxCharacters'] = NULL;
$arguments70['append'] = '&hellip;';
$arguments70['respectWordBoundaries'] = true;
$arguments70['respectHtml'] = true;
$arguments70['maxCharacters'] = 150;
// Rendering Boolean node
// Rendering Array
$array72 = array();
$array72['0'] = 1;

$expression73 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments70['respectWordBoundaries'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression73(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array72)
					),
					$renderingContext
				);
return TYPO3\CMS\Fluid\ViewHelpers\Format\CropViewHelper::renderStatic($arguments70, $renderChildrenClosure71, $renderingContext);
};
$arguments68 = array();
$arguments68['parseFuncTSPath'] = 'lib.parseFunc_RTE';

$output67 .= TYPO3\CMS\Fluid\ViewHelpers\Format\HtmlViewHelper::renderStatic($arguments68, $renderChildrenClosure69, $renderingContext);

$output67 .= '
            ';
return $output67;
};

$output56 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments57, $renderChildrenClosure58, $renderingContext);

$output56 .= '
        ';
return $output56;
};
$arguments54 = array();

$output0 .= GeorgRinger\News\ViewHelpers\RemoveMediaTagsViewHelper::renderStatic($arguments54, $renderChildrenClosure55, $renderingContext);

$output0 .= '
      </div>

      <div class="news-link">
        ';
// Rendering ViewHelper GeorgRinger\News\ViewHelpers\LinkViewHelper
$renderChildrenClosure100 = function() use ($renderingContext, $self) {
return '
          Read more →
        ';
};
$arguments99 = array();
$arguments99['additionalAttributes'] = NULL;
$arguments99['data'] = NULL;
$arguments99['aria'] = NULL;
$arguments99['class'] = NULL;
$arguments99['dir'] = NULL;
$arguments99['id'] = NULL;
$arguments99['lang'] = NULL;
$arguments99['style'] = NULL;
$arguments99['title'] = NULL;
$arguments99['accesskey'] = NULL;
$arguments99['tabindex'] = NULL;
$arguments99['onclick'] = NULL;
$arguments99['newsItem'] = NULL;
$arguments99['settings'] = array (
);
$arguments99['uriOnly'] = false;
$arguments99['configuration'] = array (
);
$arguments99['content'] = '';
$arguments99['section'] = NULL;
$array101 = array (
);$arguments99['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array101);
$array102 = array (
);$arguments99['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array102);
// Rendering Array
$array103 = array();
$array103['forceAbsoluteUrl'] = 1;
$arguments99['configuration'] = $array103;
$arguments99['class'] = 'read-more';
$array104 = array (
);$arguments99['title'] = $renderingContext->getVariableProvider()->getByPath('newsItem.title', $array104);

$output0 .= GeorgRinger\News\ViewHelpers\LinkViewHelper::renderStatic($arguments99, $renderChildrenClosure100, $renderingContext);

$output0 .= '
      </div>
    </div>
  </div>

';

return $output0;
}


}
#