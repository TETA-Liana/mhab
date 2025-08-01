<?php

class News_action_list_06788cc22f2647c9836f0d5753992717104debc4 extends \TYPO3Fluid\Fluid\Core\Compiler\AbstractCompiledTemplate {

public function getLayoutName(\TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface $renderingContext) {
$self = $this;
return (string) 'General';
}
public function hasLayout() {
return TRUE;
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
 * section content
 */
public function section_040f06fd774092478d450774f5ba30c5da78acc8(\TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface $renderingContext) {
$self = $this;
$output0 = '';

$output0 .= '
    <!--TYPO3SEARCH_end-->
    ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure2 = function() use ($renderingContext, $self) {
$output109 = '';

$output109 .= '
      ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ThenViewHelper
$renderChildrenClosure111 = function() use ($renderingContext, $self) {
$output112 = '';

$output112 .= '
        <div
          class="news-list-view news-grid-container"
          id="news-container-';
$array113 = array (
);
$output112 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [$renderingContext->getVariableProvider()->getByPath('contentObjectData.uid', $array113)]);

$output112 .= '"
        >
          ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure115 = function() use ($renderingContext, $self) {
$output163 = '';

$output163 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ThenViewHelper
$renderChildrenClosure165 = function() use ($renderingContext, $self) {
$output166 = '';

$output166 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure168 = function() use ($renderingContext, $self) {
$output170 = '';

$output170 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure172 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments171 = array();
$arguments171['section'] = NULL;
$arguments171['partial'] = NULL;
$arguments171['delegate'] = NULL;
$arguments171['renderable'] = NULL;
$arguments171['arguments'] = array (
);
$arguments171['optional'] = false;
$arguments171['default'] = NULL;
$arguments171['contentAs'] = NULL;
$arguments171['debug'] = true;
$arguments171['partial'] = 'List/Item';
// Rendering Array
$array173 = array();
$array174 = array (
);$array173['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array174);
$array175 = array (
);$array173['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array175);
$array176 = array (
);$array173['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array176);
$arguments171['arguments'] = $array173;

$output170 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments171, $renderChildrenClosure172, $renderingContext);

$output170 .= '
                ';
return $output170;
};
$arguments167 = array();
$arguments167['each'] = NULL;
$arguments167['as'] = NULL;
$arguments167['key'] = NULL;
$arguments167['reverse'] = false;
$arguments167['iteration'] = NULL;
$array169 = array (
);$arguments167['each'] = $renderingContext->getVariableProvider()->getByPath('news', $array169);
$arguments167['as'] = 'newsItem';
$arguments167['iteration'] = 'iterator';

$output166 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments167, $renderChildrenClosure168, $renderingContext);

$output166 .= '
              </div>
            ';
return $output166;
};
$arguments164 = array();

$output163 .= '';

$output163 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ElseViewHelper
$renderChildrenClosure178 = function() use ($renderingContext, $self) {
$output179 = '';

$output179 .= '
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure181 = function() use ($renderingContext, $self) {
$output185 = '';

$output185 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure187 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments186 = array();
$arguments186['section'] = NULL;
$arguments186['partial'] = NULL;
$arguments186['delegate'] = NULL;
$arguments186['renderable'] = NULL;
$arguments186['arguments'] = array (
);
$arguments186['optional'] = false;
$arguments186['default'] = NULL;
$arguments186['contentAs'] = NULL;
$arguments186['debug'] = true;
$arguments186['partial'] = 'List/Pagination';
// Rendering Array
$array188 = array();
$array189 = array (
);$array188['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array189);
$array190 = array (
);$array188['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array190);
$arguments186['arguments'] = $array188;

$output185 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments186, $renderChildrenClosure187, $renderingContext);

$output185 .= '
              ';
return $output185;
};
$arguments180 = array();
$arguments180['then'] = NULL;
$arguments180['else'] = NULL;
$arguments180['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array182 = array();
$array183 = array (
);$array182['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertAbove', $array183);

$expression184 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments180['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression184(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array182)
					),
					$renderingContext
				);
$arguments180['__thenClosure'] = $renderChildrenClosure181;

$output179 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments180, $renderChildrenClosure181, $renderingContext);

$output179 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure192 = function() use ($renderingContext, $self) {
$output194 = '';

$output194 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure196 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments195 = array();
$arguments195['section'] = NULL;
$arguments195['partial'] = NULL;
$arguments195['delegate'] = NULL;
$arguments195['renderable'] = NULL;
$arguments195['arguments'] = array (
);
$arguments195['optional'] = false;
$arguments195['default'] = NULL;
$arguments195['contentAs'] = NULL;
$arguments195['debug'] = true;
$arguments195['partial'] = 'List/Item';
// Rendering Array
$array197 = array();
$array198 = array (
);$array197['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array198);
$array199 = array (
);$array197['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array199);
$array200 = array (
);$array197['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array200);
$arguments195['arguments'] = $array197;

$output194 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments195, $renderChildrenClosure196, $renderingContext);

$output194 .= '
                ';
return $output194;
};
$arguments191 = array();
$arguments191['each'] = NULL;
$arguments191['as'] = NULL;
$arguments191['key'] = NULL;
$arguments191['reverse'] = false;
$arguments191['iteration'] = NULL;
$array193 = array (
);$arguments191['each'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator.paginatedItems', $array193);
$arguments191['as'] = 'newsItem';
$arguments191['iteration'] = 'iterator';

$output179 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments191, $renderChildrenClosure192, $renderingContext);

$output179 .= '
              </div>
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure202 = function() use ($renderingContext, $self) {
$output206 = '';

$output206 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure208 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments207 = array();
$arguments207['section'] = NULL;
$arguments207['partial'] = NULL;
$arguments207['delegate'] = NULL;
$arguments207['renderable'] = NULL;
$arguments207['arguments'] = array (
);
$arguments207['optional'] = false;
$arguments207['default'] = NULL;
$arguments207['contentAs'] = NULL;
$arguments207['debug'] = true;
$arguments207['partial'] = 'List/Pagination';
// Rendering Array
$array209 = array();
$array210 = array (
);$array209['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array210);
$array211 = array (
);$array209['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array211);
$arguments207['arguments'] = $array209;

$output206 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments207, $renderChildrenClosure208, $renderingContext);

$output206 .= '
              ';
return $output206;
};
$arguments201 = array();
$arguments201['then'] = NULL;
$arguments201['else'] = NULL;
$arguments201['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array203 = array();
$array204 = array (
);$array203['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertBelow', $array204);

$expression205 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments201['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression205(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array203)
					),
					$renderingContext
				);
$arguments201['__thenClosure'] = $renderChildrenClosure202;

$output179 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments201, $renderChildrenClosure202, $renderingContext);

$output179 .= '
            ';
return $output179;
};
$arguments177 = array();
$arguments177['if'] = NULL;

$output163 .= '';

$output163 .= '
          ';
return $output163;
};
$arguments114 = array();
$arguments114['then'] = NULL;
$arguments114['else'] = NULL;
$arguments114['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array160 = array();
$array161 = array (
);$array160['0'] = $renderingContext->getVariableProvider()->getByPath('settings.hidePagination', $array161);

$expression162 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments114['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression162(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array160)
					),
					$renderingContext
				);
$arguments114['__thenClosure'] = function() use ($renderingContext, $self) {
$output116 = '';

$output116 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure118 = function() use ($renderingContext, $self) {
$output120 = '';

$output120 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure122 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments121 = array();
$arguments121['section'] = NULL;
$arguments121['partial'] = NULL;
$arguments121['delegate'] = NULL;
$arguments121['renderable'] = NULL;
$arguments121['arguments'] = array (
);
$arguments121['optional'] = false;
$arguments121['default'] = NULL;
$arguments121['contentAs'] = NULL;
$arguments121['debug'] = true;
$arguments121['partial'] = 'List/Item';
// Rendering Array
$array123 = array();
$array124 = array (
);$array123['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array124);
$array125 = array (
);$array123['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array125);
$array126 = array (
);$array123['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array126);
$arguments121['arguments'] = $array123;

$output120 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments121, $renderChildrenClosure122, $renderingContext);

$output120 .= '
                ';
return $output120;
};
$arguments117 = array();
$arguments117['each'] = NULL;
$arguments117['as'] = NULL;
$arguments117['key'] = NULL;
$arguments117['reverse'] = false;
$arguments117['iteration'] = NULL;
$array119 = array (
);$arguments117['each'] = $renderingContext->getVariableProvider()->getByPath('news', $array119);
$arguments117['as'] = 'newsItem';
$arguments117['iteration'] = 'iterator';

$output116 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments117, $renderChildrenClosure118, $renderingContext);

$output116 .= '
              </div>
            ';
return $output116;
};
$arguments114['__elseClosures'][] = function() use ($renderingContext, $self) {
$output127 = '';

$output127 .= '
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure129 = function() use ($renderingContext, $self) {
$output133 = '';

$output133 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure135 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments134 = array();
$arguments134['section'] = NULL;
$arguments134['partial'] = NULL;
$arguments134['delegate'] = NULL;
$arguments134['renderable'] = NULL;
$arguments134['arguments'] = array (
);
$arguments134['optional'] = false;
$arguments134['default'] = NULL;
$arguments134['contentAs'] = NULL;
$arguments134['debug'] = true;
$arguments134['partial'] = 'List/Pagination';
// Rendering Array
$array136 = array();
$array137 = array (
);$array136['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array137);
$array138 = array (
);$array136['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array138);
$arguments134['arguments'] = $array136;

$output133 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments134, $renderChildrenClosure135, $renderingContext);

$output133 .= '
              ';
return $output133;
};
$arguments128 = array();
$arguments128['then'] = NULL;
$arguments128['else'] = NULL;
$arguments128['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array130 = array();
$array131 = array (
);$array130['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertAbove', $array131);

$expression132 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments128['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression132(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array130)
					),
					$renderingContext
				);
$arguments128['__thenClosure'] = $renderChildrenClosure129;

$output127 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments128, $renderChildrenClosure129, $renderingContext);

$output127 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure140 = function() use ($renderingContext, $self) {
$output142 = '';

$output142 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure144 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments143 = array();
$arguments143['section'] = NULL;
$arguments143['partial'] = NULL;
$arguments143['delegate'] = NULL;
$arguments143['renderable'] = NULL;
$arguments143['arguments'] = array (
);
$arguments143['optional'] = false;
$arguments143['default'] = NULL;
$arguments143['contentAs'] = NULL;
$arguments143['debug'] = true;
$arguments143['partial'] = 'List/Item';
// Rendering Array
$array145 = array();
$array146 = array (
);$array145['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array146);
$array147 = array (
);$array145['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array147);
$array148 = array (
);$array145['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array148);
$arguments143['arguments'] = $array145;

$output142 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments143, $renderChildrenClosure144, $renderingContext);

$output142 .= '
                ';
return $output142;
};
$arguments139 = array();
$arguments139['each'] = NULL;
$arguments139['as'] = NULL;
$arguments139['key'] = NULL;
$arguments139['reverse'] = false;
$arguments139['iteration'] = NULL;
$array141 = array (
);$arguments139['each'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator.paginatedItems', $array141);
$arguments139['as'] = 'newsItem';
$arguments139['iteration'] = 'iterator';

$output127 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments139, $renderChildrenClosure140, $renderingContext);

$output127 .= '
              </div>
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure150 = function() use ($renderingContext, $self) {
$output154 = '';

$output154 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure156 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments155 = array();
$arguments155['section'] = NULL;
$arguments155['partial'] = NULL;
$arguments155['delegate'] = NULL;
$arguments155['renderable'] = NULL;
$arguments155['arguments'] = array (
);
$arguments155['optional'] = false;
$arguments155['default'] = NULL;
$arguments155['contentAs'] = NULL;
$arguments155['debug'] = true;
$arguments155['partial'] = 'List/Pagination';
// Rendering Array
$array157 = array();
$array158 = array (
);$array157['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array158);
$array159 = array (
);$array157['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array159);
$arguments155['arguments'] = $array157;

$output154 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments155, $renderChildrenClosure156, $renderingContext);

$output154 .= '
              ';
return $output154;
};
$arguments149 = array();
$arguments149['then'] = NULL;
$arguments149['else'] = NULL;
$arguments149['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array151 = array();
$array152 = array (
);$array151['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertBelow', $array152);

$expression153 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments149['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression153(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array151)
					),
					$renderingContext
				);
$arguments149['__thenClosure'] = $renderChildrenClosure150;

$output127 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments149, $renderChildrenClosure150, $renderingContext);

$output127 .= '
            ';
return $output127;
};

$output112 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments114, $renderChildrenClosure115, $renderingContext);

$output112 .= '
        </div>
      ';
return $output112;
};
$arguments110 = array();

$output109 .= '';

$output109 .= '
      ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ElseViewHelper
$renderChildrenClosure213 = function() use ($renderingContext, $self) {
$output214 = '';

$output214 .= '
        <div class="no-news-found">
          ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper
$renderChildrenClosure216 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments215 = array();
$arguments215['key'] = NULL;
$arguments215['id'] = NULL;
$arguments215['default'] = NULL;
$arguments215['arguments'] = NULL;
$arguments215['extensionName'] = NULL;
$arguments215['languageKey'] = NULL;
$arguments215['alternativeLanguageKeys'] = NULL;
$arguments215['key'] = 'list_nonewsfound';

$output214 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper::renderStatic($arguments215, $renderChildrenClosure216, $renderingContext)]);

$output214 .= '
        </div>
      ';
return $output214;
};
$arguments212 = array();
$arguments212['if'] = NULL;

$output109 .= '';

$output109 .= '
    ';
return $output109;
};
$arguments1 = array();
$arguments1['then'] = NULL;
$arguments1['else'] = NULL;
$arguments1['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array106 = array();
$array107 = array (
);$array106['0'] = $renderingContext->getVariableProvider()->getByPath('news', $array107);

$expression108 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments1['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression108(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array106)
					),
					$renderingContext
				);
$arguments1['__thenClosure'] = function() use ($renderingContext, $self) {
$output3 = '';

$output3 .= '
        <div
          class="news-list-view news-grid-container"
          id="news-container-';
$array4 = array (
);
$output3 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [$renderingContext->getVariableProvider()->getByPath('contentObjectData.uid', $array4)]);

$output3 .= '"
        >
          ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure6 = function() use ($renderingContext, $self) {
$output54 = '';

$output54 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ThenViewHelper
$renderChildrenClosure56 = function() use ($renderingContext, $self) {
$output57 = '';

$output57 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure59 = function() use ($renderingContext, $self) {
$output61 = '';

$output61 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure63 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments62 = array();
$arguments62['section'] = NULL;
$arguments62['partial'] = NULL;
$arguments62['delegate'] = NULL;
$arguments62['renderable'] = NULL;
$arguments62['arguments'] = array (
);
$arguments62['optional'] = false;
$arguments62['default'] = NULL;
$arguments62['contentAs'] = NULL;
$arguments62['debug'] = true;
$arguments62['partial'] = 'List/Item';
// Rendering Array
$array64 = array();
$array65 = array (
);$array64['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array65);
$array66 = array (
);$array64['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array66);
$array67 = array (
);$array64['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array67);
$arguments62['arguments'] = $array64;

$output61 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments62, $renderChildrenClosure63, $renderingContext);

$output61 .= '
                ';
return $output61;
};
$arguments58 = array();
$arguments58['each'] = NULL;
$arguments58['as'] = NULL;
$arguments58['key'] = NULL;
$arguments58['reverse'] = false;
$arguments58['iteration'] = NULL;
$array60 = array (
);$arguments58['each'] = $renderingContext->getVariableProvider()->getByPath('news', $array60);
$arguments58['as'] = 'newsItem';
$arguments58['iteration'] = 'iterator';

$output57 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments58, $renderChildrenClosure59, $renderingContext);

$output57 .= '
              </div>
            ';
return $output57;
};
$arguments55 = array();

$output54 .= '';

$output54 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ElseViewHelper
$renderChildrenClosure69 = function() use ($renderingContext, $self) {
$output70 = '';

$output70 .= '
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure72 = function() use ($renderingContext, $self) {
$output76 = '';

$output76 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure78 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments77 = array();
$arguments77['section'] = NULL;
$arguments77['partial'] = NULL;
$arguments77['delegate'] = NULL;
$arguments77['renderable'] = NULL;
$arguments77['arguments'] = array (
);
$arguments77['optional'] = false;
$arguments77['default'] = NULL;
$arguments77['contentAs'] = NULL;
$arguments77['debug'] = true;
$arguments77['partial'] = 'List/Pagination';
// Rendering Array
$array79 = array();
$array80 = array (
);$array79['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array80);
$array81 = array (
);$array79['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array81);
$arguments77['arguments'] = $array79;

$output76 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments77, $renderChildrenClosure78, $renderingContext);

$output76 .= '
              ';
return $output76;
};
$arguments71 = array();
$arguments71['then'] = NULL;
$arguments71['else'] = NULL;
$arguments71['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array73 = array();
$array74 = array (
);$array73['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertAbove', $array74);

$expression75 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments71['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression75(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array73)
					),
					$renderingContext
				);
$arguments71['__thenClosure'] = $renderChildrenClosure72;

$output70 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments71, $renderChildrenClosure72, $renderingContext);

$output70 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure83 = function() use ($renderingContext, $self) {
$output85 = '';

$output85 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure87 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments86 = array();
$arguments86['section'] = NULL;
$arguments86['partial'] = NULL;
$arguments86['delegate'] = NULL;
$arguments86['renderable'] = NULL;
$arguments86['arguments'] = array (
);
$arguments86['optional'] = false;
$arguments86['default'] = NULL;
$arguments86['contentAs'] = NULL;
$arguments86['debug'] = true;
$arguments86['partial'] = 'List/Item';
// Rendering Array
$array88 = array();
$array89 = array (
);$array88['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array89);
$array90 = array (
);$array88['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array90);
$array91 = array (
);$array88['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array91);
$arguments86['arguments'] = $array88;

$output85 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments86, $renderChildrenClosure87, $renderingContext);

$output85 .= '
                ';
return $output85;
};
$arguments82 = array();
$arguments82['each'] = NULL;
$arguments82['as'] = NULL;
$arguments82['key'] = NULL;
$arguments82['reverse'] = false;
$arguments82['iteration'] = NULL;
$array84 = array (
);$arguments82['each'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator.paginatedItems', $array84);
$arguments82['as'] = 'newsItem';
$arguments82['iteration'] = 'iterator';

$output70 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments82, $renderChildrenClosure83, $renderingContext);

$output70 .= '
              </div>
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure93 = function() use ($renderingContext, $self) {
$output97 = '';

$output97 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure99 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments98 = array();
$arguments98['section'] = NULL;
$arguments98['partial'] = NULL;
$arguments98['delegate'] = NULL;
$arguments98['renderable'] = NULL;
$arguments98['arguments'] = array (
);
$arguments98['optional'] = false;
$arguments98['default'] = NULL;
$arguments98['contentAs'] = NULL;
$arguments98['debug'] = true;
$arguments98['partial'] = 'List/Pagination';
// Rendering Array
$array100 = array();
$array101 = array (
);$array100['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array101);
$array102 = array (
);$array100['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array102);
$arguments98['arguments'] = $array100;

$output97 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments98, $renderChildrenClosure99, $renderingContext);

$output97 .= '
              ';
return $output97;
};
$arguments92 = array();
$arguments92['then'] = NULL;
$arguments92['else'] = NULL;
$arguments92['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array94 = array();
$array95 = array (
);$array94['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertBelow', $array95);

$expression96 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments92['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression96(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array94)
					),
					$renderingContext
				);
$arguments92['__thenClosure'] = $renderChildrenClosure93;

$output70 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments92, $renderChildrenClosure93, $renderingContext);

$output70 .= '
            ';
return $output70;
};
$arguments68 = array();
$arguments68['if'] = NULL;

$output54 .= '';

$output54 .= '
          ';
return $output54;
};
$arguments5 = array();
$arguments5['then'] = NULL;
$arguments5['else'] = NULL;
$arguments5['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array51 = array();
$array52 = array (
);$array51['0'] = $renderingContext->getVariableProvider()->getByPath('settings.hidePagination', $array52);

$expression53 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments5['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression53(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array51)
					),
					$renderingContext
				);
$arguments5['__thenClosure'] = function() use ($renderingContext, $self) {
$output7 = '';

$output7 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure9 = function() use ($renderingContext, $self) {
$output11 = '';

$output11 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure13 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments12 = array();
$arguments12['section'] = NULL;
$arguments12['partial'] = NULL;
$arguments12['delegate'] = NULL;
$arguments12['renderable'] = NULL;
$arguments12['arguments'] = array (
);
$arguments12['optional'] = false;
$arguments12['default'] = NULL;
$arguments12['contentAs'] = NULL;
$arguments12['debug'] = true;
$arguments12['partial'] = 'List/Item';
// Rendering Array
$array14 = array();
$array15 = array (
);$array14['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array15);
$array16 = array (
);$array14['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array16);
$array17 = array (
);$array14['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array17);
$arguments12['arguments'] = $array14;

$output11 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments12, $renderChildrenClosure13, $renderingContext);

$output11 .= '
                ';
return $output11;
};
$arguments8 = array();
$arguments8['each'] = NULL;
$arguments8['as'] = NULL;
$arguments8['key'] = NULL;
$arguments8['reverse'] = false;
$arguments8['iteration'] = NULL;
$array10 = array (
);$arguments8['each'] = $renderingContext->getVariableProvider()->getByPath('news', $array10);
$arguments8['as'] = 'newsItem';
$arguments8['iteration'] = 'iterator';

$output7 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments8, $renderChildrenClosure9, $renderingContext);

$output7 .= '
              </div>
            ';
return $output7;
};
$arguments5['__elseClosures'][] = function() use ($renderingContext, $self) {
$output18 = '';

$output18 .= '
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure20 = function() use ($renderingContext, $self) {
$output24 = '';

$output24 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure26 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments25 = array();
$arguments25['section'] = NULL;
$arguments25['partial'] = NULL;
$arguments25['delegate'] = NULL;
$arguments25['renderable'] = NULL;
$arguments25['arguments'] = array (
);
$arguments25['optional'] = false;
$arguments25['default'] = NULL;
$arguments25['contentAs'] = NULL;
$arguments25['debug'] = true;
$arguments25['partial'] = 'List/Pagination';
// Rendering Array
$array27 = array();
$array28 = array (
);$array27['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array28);
$array29 = array (
);$array27['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array29);
$arguments25['arguments'] = $array27;

$output24 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments25, $renderChildrenClosure26, $renderingContext);

$output24 .= '
              ';
return $output24;
};
$arguments19 = array();
$arguments19['then'] = NULL;
$arguments19['else'] = NULL;
$arguments19['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array21 = array();
$array22 = array (
);$array21['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertAbove', $array22);

$expression23 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments19['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression23(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array21)
					),
					$renderingContext
				);
$arguments19['__thenClosure'] = $renderChildrenClosure20;

$output18 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments19, $renderChildrenClosure20, $renderingContext);

$output18 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure31 = function() use ($renderingContext, $self) {
$output33 = '';

$output33 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure35 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments34 = array();
$arguments34['section'] = NULL;
$arguments34['partial'] = NULL;
$arguments34['delegate'] = NULL;
$arguments34['renderable'] = NULL;
$arguments34['arguments'] = array (
);
$arguments34['optional'] = false;
$arguments34['default'] = NULL;
$arguments34['contentAs'] = NULL;
$arguments34['debug'] = true;
$arguments34['partial'] = 'List/Item';
// Rendering Array
$array36 = array();
$array37 = array (
);$array36['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array37);
$array38 = array (
);$array36['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array38);
$array39 = array (
);$array36['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array39);
$arguments34['arguments'] = $array36;

$output33 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments34, $renderChildrenClosure35, $renderingContext);

$output33 .= '
                ';
return $output33;
};
$arguments30 = array();
$arguments30['each'] = NULL;
$arguments30['as'] = NULL;
$arguments30['key'] = NULL;
$arguments30['reverse'] = false;
$arguments30['iteration'] = NULL;
$array32 = array (
);$arguments30['each'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator.paginatedItems', $array32);
$arguments30['as'] = 'newsItem';
$arguments30['iteration'] = 'iterator';

$output18 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments30, $renderChildrenClosure31, $renderingContext);

$output18 .= '
              </div>
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure41 = function() use ($renderingContext, $self) {
$output45 = '';

$output45 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure47 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments46 = array();
$arguments46['section'] = NULL;
$arguments46['partial'] = NULL;
$arguments46['delegate'] = NULL;
$arguments46['renderable'] = NULL;
$arguments46['arguments'] = array (
);
$arguments46['optional'] = false;
$arguments46['default'] = NULL;
$arguments46['contentAs'] = NULL;
$arguments46['debug'] = true;
$arguments46['partial'] = 'List/Pagination';
// Rendering Array
$array48 = array();
$array49 = array (
);$array48['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array49);
$array50 = array (
);$array48['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array50);
$arguments46['arguments'] = $array48;

$output45 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments46, $renderChildrenClosure47, $renderingContext);

$output45 .= '
              ';
return $output45;
};
$arguments40 = array();
$arguments40['then'] = NULL;
$arguments40['else'] = NULL;
$arguments40['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array42 = array();
$array43 = array (
);$array42['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertBelow', $array43);

$expression44 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments40['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression44(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array42)
					),
					$renderingContext
				);
$arguments40['__thenClosure'] = $renderChildrenClosure41;

$output18 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments40, $renderChildrenClosure41, $renderingContext);

$output18 .= '
            ';
return $output18;
};

$output3 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments5, $renderChildrenClosure6, $renderingContext);

$output3 .= '
        </div>
      ';
return $output3;
};
$arguments1['__elseClosures'][] = function() use ($renderingContext, $self) {
$output103 = '';

$output103 .= '
        <div class="no-news-found">
          ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper
$renderChildrenClosure105 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments104 = array();
$arguments104['key'] = NULL;
$arguments104['id'] = NULL;
$arguments104['default'] = NULL;
$arguments104['arguments'] = NULL;
$arguments104['extensionName'] = NULL;
$arguments104['languageKey'] = NULL;
$arguments104['alternativeLanguageKeys'] = NULL;
$arguments104['key'] = 'list_nonewsfound';

$output103 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper::renderStatic($arguments104, $renderChildrenClosure105, $renderingContext)]);

$output103 .= '
        </div>
      ';
return $output103;
};

$output0 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments1, $renderChildrenClosure2, $renderingContext);

$output0 .= '
    <!--TYPO3SEARCH_begin-->
  ';

return $output0;
}
/**
 * Main Render function
 */
public function render(\TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface $renderingContext) {
$self = $this;
$output217 = '';

$output217 .= '
  ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\LayoutViewHelper
$renderChildrenClosure219 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments218 = array();
$arguments218['name'] = NULL;
$arguments218['name'] = 'General';

$output217 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [NULL]);

$output217 .= '
  <!--
	=====================
		Templates/News/List.html
-->

  ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\SectionViewHelper
$renderChildrenClosure221 = function() use ($renderingContext, $self) {
$output222 = '';

$output222 .= '
    <!--TYPO3SEARCH_end-->
    ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure224 = function() use ($renderingContext, $self) {
$output331 = '';

$output331 .= '
      ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ThenViewHelper
$renderChildrenClosure333 = function() use ($renderingContext, $self) {
$output334 = '';

$output334 .= '
        <div
          class="news-list-view news-grid-container"
          id="news-container-';
$array335 = array (
);
$output334 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [$renderingContext->getVariableProvider()->getByPath('contentObjectData.uid', $array335)]);

$output334 .= '"
        >
          ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure337 = function() use ($renderingContext, $self) {
$output385 = '';

$output385 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ThenViewHelper
$renderChildrenClosure387 = function() use ($renderingContext, $self) {
$output388 = '';

$output388 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure390 = function() use ($renderingContext, $self) {
$output392 = '';

$output392 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure394 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments393 = array();
$arguments393['section'] = NULL;
$arguments393['partial'] = NULL;
$arguments393['delegate'] = NULL;
$arguments393['renderable'] = NULL;
$arguments393['arguments'] = array (
);
$arguments393['optional'] = false;
$arguments393['default'] = NULL;
$arguments393['contentAs'] = NULL;
$arguments393['debug'] = true;
$arguments393['partial'] = 'List/Item';
// Rendering Array
$array395 = array();
$array396 = array (
);$array395['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array396);
$array397 = array (
);$array395['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array397);
$array398 = array (
);$array395['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array398);
$arguments393['arguments'] = $array395;

$output392 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments393, $renderChildrenClosure394, $renderingContext);

$output392 .= '
                ';
return $output392;
};
$arguments389 = array();
$arguments389['each'] = NULL;
$arguments389['as'] = NULL;
$arguments389['key'] = NULL;
$arguments389['reverse'] = false;
$arguments389['iteration'] = NULL;
$array391 = array (
);$arguments389['each'] = $renderingContext->getVariableProvider()->getByPath('news', $array391);
$arguments389['as'] = 'newsItem';
$arguments389['iteration'] = 'iterator';

$output388 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments389, $renderChildrenClosure390, $renderingContext);

$output388 .= '
              </div>
            ';
return $output388;
};
$arguments386 = array();

$output385 .= '';

$output385 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ElseViewHelper
$renderChildrenClosure400 = function() use ($renderingContext, $self) {
$output401 = '';

$output401 .= '
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure403 = function() use ($renderingContext, $self) {
$output407 = '';

$output407 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure409 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments408 = array();
$arguments408['section'] = NULL;
$arguments408['partial'] = NULL;
$arguments408['delegate'] = NULL;
$arguments408['renderable'] = NULL;
$arguments408['arguments'] = array (
);
$arguments408['optional'] = false;
$arguments408['default'] = NULL;
$arguments408['contentAs'] = NULL;
$arguments408['debug'] = true;
$arguments408['partial'] = 'List/Pagination';
// Rendering Array
$array410 = array();
$array411 = array (
);$array410['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array411);
$array412 = array (
);$array410['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array412);
$arguments408['arguments'] = $array410;

$output407 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments408, $renderChildrenClosure409, $renderingContext);

$output407 .= '
              ';
return $output407;
};
$arguments402 = array();
$arguments402['then'] = NULL;
$arguments402['else'] = NULL;
$arguments402['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array404 = array();
$array405 = array (
);$array404['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertAbove', $array405);

$expression406 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments402['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression406(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array404)
					),
					$renderingContext
				);
$arguments402['__thenClosure'] = $renderChildrenClosure403;

$output401 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments402, $renderChildrenClosure403, $renderingContext);

$output401 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure414 = function() use ($renderingContext, $self) {
$output416 = '';

$output416 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure418 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments417 = array();
$arguments417['section'] = NULL;
$arguments417['partial'] = NULL;
$arguments417['delegate'] = NULL;
$arguments417['renderable'] = NULL;
$arguments417['arguments'] = array (
);
$arguments417['optional'] = false;
$arguments417['default'] = NULL;
$arguments417['contentAs'] = NULL;
$arguments417['debug'] = true;
$arguments417['partial'] = 'List/Item';
// Rendering Array
$array419 = array();
$array420 = array (
);$array419['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array420);
$array421 = array (
);$array419['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array421);
$array422 = array (
);$array419['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array422);
$arguments417['arguments'] = $array419;

$output416 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments417, $renderChildrenClosure418, $renderingContext);

$output416 .= '
                ';
return $output416;
};
$arguments413 = array();
$arguments413['each'] = NULL;
$arguments413['as'] = NULL;
$arguments413['key'] = NULL;
$arguments413['reverse'] = false;
$arguments413['iteration'] = NULL;
$array415 = array (
);$arguments413['each'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator.paginatedItems', $array415);
$arguments413['as'] = 'newsItem';
$arguments413['iteration'] = 'iterator';

$output401 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments413, $renderChildrenClosure414, $renderingContext);

$output401 .= '
              </div>
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure424 = function() use ($renderingContext, $self) {
$output428 = '';

$output428 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure430 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments429 = array();
$arguments429['section'] = NULL;
$arguments429['partial'] = NULL;
$arguments429['delegate'] = NULL;
$arguments429['renderable'] = NULL;
$arguments429['arguments'] = array (
);
$arguments429['optional'] = false;
$arguments429['default'] = NULL;
$arguments429['contentAs'] = NULL;
$arguments429['debug'] = true;
$arguments429['partial'] = 'List/Pagination';
// Rendering Array
$array431 = array();
$array432 = array (
);$array431['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array432);
$array433 = array (
);$array431['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array433);
$arguments429['arguments'] = $array431;

$output428 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments429, $renderChildrenClosure430, $renderingContext);

$output428 .= '
              ';
return $output428;
};
$arguments423 = array();
$arguments423['then'] = NULL;
$arguments423['else'] = NULL;
$arguments423['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array425 = array();
$array426 = array (
);$array425['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertBelow', $array426);

$expression427 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments423['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression427(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array425)
					),
					$renderingContext
				);
$arguments423['__thenClosure'] = $renderChildrenClosure424;

$output401 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments423, $renderChildrenClosure424, $renderingContext);

$output401 .= '
            ';
return $output401;
};
$arguments399 = array();
$arguments399['if'] = NULL;

$output385 .= '';

$output385 .= '
          ';
return $output385;
};
$arguments336 = array();
$arguments336['then'] = NULL;
$arguments336['else'] = NULL;
$arguments336['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array382 = array();
$array383 = array (
);$array382['0'] = $renderingContext->getVariableProvider()->getByPath('settings.hidePagination', $array383);

$expression384 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments336['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression384(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array382)
					),
					$renderingContext
				);
$arguments336['__thenClosure'] = function() use ($renderingContext, $self) {
$output338 = '';

$output338 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure340 = function() use ($renderingContext, $self) {
$output342 = '';

$output342 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure344 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments343 = array();
$arguments343['section'] = NULL;
$arguments343['partial'] = NULL;
$arguments343['delegate'] = NULL;
$arguments343['renderable'] = NULL;
$arguments343['arguments'] = array (
);
$arguments343['optional'] = false;
$arguments343['default'] = NULL;
$arguments343['contentAs'] = NULL;
$arguments343['debug'] = true;
$arguments343['partial'] = 'List/Item';
// Rendering Array
$array345 = array();
$array346 = array (
);$array345['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array346);
$array347 = array (
);$array345['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array347);
$array348 = array (
);$array345['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array348);
$arguments343['arguments'] = $array345;

$output342 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments343, $renderChildrenClosure344, $renderingContext);

$output342 .= '
                ';
return $output342;
};
$arguments339 = array();
$arguments339['each'] = NULL;
$arguments339['as'] = NULL;
$arguments339['key'] = NULL;
$arguments339['reverse'] = false;
$arguments339['iteration'] = NULL;
$array341 = array (
);$arguments339['each'] = $renderingContext->getVariableProvider()->getByPath('news', $array341);
$arguments339['as'] = 'newsItem';
$arguments339['iteration'] = 'iterator';

$output338 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments339, $renderChildrenClosure340, $renderingContext);

$output338 .= '
              </div>
            ';
return $output338;
};
$arguments336['__elseClosures'][] = function() use ($renderingContext, $self) {
$output349 = '';

$output349 .= '
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure351 = function() use ($renderingContext, $self) {
$output355 = '';

$output355 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure357 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments356 = array();
$arguments356['section'] = NULL;
$arguments356['partial'] = NULL;
$arguments356['delegate'] = NULL;
$arguments356['renderable'] = NULL;
$arguments356['arguments'] = array (
);
$arguments356['optional'] = false;
$arguments356['default'] = NULL;
$arguments356['contentAs'] = NULL;
$arguments356['debug'] = true;
$arguments356['partial'] = 'List/Pagination';
// Rendering Array
$array358 = array();
$array359 = array (
);$array358['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array359);
$array360 = array (
);$array358['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array360);
$arguments356['arguments'] = $array358;

$output355 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments356, $renderChildrenClosure357, $renderingContext);

$output355 .= '
              ';
return $output355;
};
$arguments350 = array();
$arguments350['then'] = NULL;
$arguments350['else'] = NULL;
$arguments350['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array352 = array();
$array353 = array (
);$array352['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertAbove', $array353);

$expression354 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments350['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression354(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array352)
					),
					$renderingContext
				);
$arguments350['__thenClosure'] = $renderChildrenClosure351;

$output349 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments350, $renderChildrenClosure351, $renderingContext);

$output349 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure362 = function() use ($renderingContext, $self) {
$output364 = '';

$output364 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure366 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments365 = array();
$arguments365['section'] = NULL;
$arguments365['partial'] = NULL;
$arguments365['delegate'] = NULL;
$arguments365['renderable'] = NULL;
$arguments365['arguments'] = array (
);
$arguments365['optional'] = false;
$arguments365['default'] = NULL;
$arguments365['contentAs'] = NULL;
$arguments365['debug'] = true;
$arguments365['partial'] = 'List/Item';
// Rendering Array
$array367 = array();
$array368 = array (
);$array367['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array368);
$array369 = array (
);$array367['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array369);
$array370 = array (
);$array367['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array370);
$arguments365['arguments'] = $array367;

$output364 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments365, $renderChildrenClosure366, $renderingContext);

$output364 .= '
                ';
return $output364;
};
$arguments361 = array();
$arguments361['each'] = NULL;
$arguments361['as'] = NULL;
$arguments361['key'] = NULL;
$arguments361['reverse'] = false;
$arguments361['iteration'] = NULL;
$array363 = array (
);$arguments361['each'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator.paginatedItems', $array363);
$arguments361['as'] = 'newsItem';
$arguments361['iteration'] = 'iterator';

$output349 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments361, $renderChildrenClosure362, $renderingContext);

$output349 .= '
              </div>
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure372 = function() use ($renderingContext, $self) {
$output376 = '';

$output376 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure378 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments377 = array();
$arguments377['section'] = NULL;
$arguments377['partial'] = NULL;
$arguments377['delegate'] = NULL;
$arguments377['renderable'] = NULL;
$arguments377['arguments'] = array (
);
$arguments377['optional'] = false;
$arguments377['default'] = NULL;
$arguments377['contentAs'] = NULL;
$arguments377['debug'] = true;
$arguments377['partial'] = 'List/Pagination';
// Rendering Array
$array379 = array();
$array380 = array (
);$array379['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array380);
$array381 = array (
);$array379['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array381);
$arguments377['arguments'] = $array379;

$output376 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments377, $renderChildrenClosure378, $renderingContext);

$output376 .= '
              ';
return $output376;
};
$arguments371 = array();
$arguments371['then'] = NULL;
$arguments371['else'] = NULL;
$arguments371['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array373 = array();
$array374 = array (
);$array373['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertBelow', $array374);

$expression375 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments371['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression375(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array373)
					),
					$renderingContext
				);
$arguments371['__thenClosure'] = $renderChildrenClosure372;

$output349 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments371, $renderChildrenClosure372, $renderingContext);

$output349 .= '
            ';
return $output349;
};

$output334 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments336, $renderChildrenClosure337, $renderingContext);

$output334 .= '
        </div>
      ';
return $output334;
};
$arguments332 = array();

$output331 .= '';

$output331 .= '
      ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ElseViewHelper
$renderChildrenClosure435 = function() use ($renderingContext, $self) {
$output436 = '';

$output436 .= '
        <div class="no-news-found">
          ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper
$renderChildrenClosure438 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments437 = array();
$arguments437['key'] = NULL;
$arguments437['id'] = NULL;
$arguments437['default'] = NULL;
$arguments437['arguments'] = NULL;
$arguments437['extensionName'] = NULL;
$arguments437['languageKey'] = NULL;
$arguments437['alternativeLanguageKeys'] = NULL;
$arguments437['key'] = 'list_nonewsfound';

$output436 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper::renderStatic($arguments437, $renderChildrenClosure438, $renderingContext)]);

$output436 .= '
        </div>
      ';
return $output436;
};
$arguments434 = array();
$arguments434['if'] = NULL;

$output331 .= '';

$output331 .= '
    ';
return $output331;
};
$arguments223 = array();
$arguments223['then'] = NULL;
$arguments223['else'] = NULL;
$arguments223['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array328 = array();
$array329 = array (
);$array328['0'] = $renderingContext->getVariableProvider()->getByPath('news', $array329);

$expression330 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments223['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression330(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array328)
					),
					$renderingContext
				);
$arguments223['__thenClosure'] = function() use ($renderingContext, $self) {
$output225 = '';

$output225 .= '
        <div
          class="news-list-view news-grid-container"
          id="news-container-';
$array226 = array (
);
$output225 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [$renderingContext->getVariableProvider()->getByPath('contentObjectData.uid', $array226)]);

$output225 .= '"
        >
          ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure228 = function() use ($renderingContext, $self) {
$output276 = '';

$output276 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ThenViewHelper
$renderChildrenClosure278 = function() use ($renderingContext, $self) {
$output279 = '';

$output279 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure281 = function() use ($renderingContext, $self) {
$output283 = '';

$output283 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure285 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments284 = array();
$arguments284['section'] = NULL;
$arguments284['partial'] = NULL;
$arguments284['delegate'] = NULL;
$arguments284['renderable'] = NULL;
$arguments284['arguments'] = array (
);
$arguments284['optional'] = false;
$arguments284['default'] = NULL;
$arguments284['contentAs'] = NULL;
$arguments284['debug'] = true;
$arguments284['partial'] = 'List/Item';
// Rendering Array
$array286 = array();
$array287 = array (
);$array286['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array287);
$array288 = array (
);$array286['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array288);
$array289 = array (
);$array286['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array289);
$arguments284['arguments'] = $array286;

$output283 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments284, $renderChildrenClosure285, $renderingContext);

$output283 .= '
                ';
return $output283;
};
$arguments280 = array();
$arguments280['each'] = NULL;
$arguments280['as'] = NULL;
$arguments280['key'] = NULL;
$arguments280['reverse'] = false;
$arguments280['iteration'] = NULL;
$array282 = array (
);$arguments280['each'] = $renderingContext->getVariableProvider()->getByPath('news', $array282);
$arguments280['as'] = 'newsItem';
$arguments280['iteration'] = 'iterator';

$output279 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments280, $renderChildrenClosure281, $renderingContext);

$output279 .= '
              </div>
            ';
return $output279;
};
$arguments277 = array();

$output276 .= '';

$output276 .= '
            ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ElseViewHelper
$renderChildrenClosure291 = function() use ($renderingContext, $self) {
$output292 = '';

$output292 .= '
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure294 = function() use ($renderingContext, $self) {
$output298 = '';

$output298 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure300 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments299 = array();
$arguments299['section'] = NULL;
$arguments299['partial'] = NULL;
$arguments299['delegate'] = NULL;
$arguments299['renderable'] = NULL;
$arguments299['arguments'] = array (
);
$arguments299['optional'] = false;
$arguments299['default'] = NULL;
$arguments299['contentAs'] = NULL;
$arguments299['debug'] = true;
$arguments299['partial'] = 'List/Pagination';
// Rendering Array
$array301 = array();
$array302 = array (
);$array301['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array302);
$array303 = array (
);$array301['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array303);
$arguments299['arguments'] = $array301;

$output298 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments299, $renderChildrenClosure300, $renderingContext);

$output298 .= '
              ';
return $output298;
};
$arguments293 = array();
$arguments293['then'] = NULL;
$arguments293['else'] = NULL;
$arguments293['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array295 = array();
$array296 = array (
);$array295['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertAbove', $array296);

$expression297 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments293['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression297(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array295)
					),
					$renderingContext
				);
$arguments293['__thenClosure'] = $renderChildrenClosure294;

$output292 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments293, $renderChildrenClosure294, $renderingContext);

$output292 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure305 = function() use ($renderingContext, $self) {
$output307 = '';

$output307 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure309 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments308 = array();
$arguments308['section'] = NULL;
$arguments308['partial'] = NULL;
$arguments308['delegate'] = NULL;
$arguments308['renderable'] = NULL;
$arguments308['arguments'] = array (
);
$arguments308['optional'] = false;
$arguments308['default'] = NULL;
$arguments308['contentAs'] = NULL;
$arguments308['debug'] = true;
$arguments308['partial'] = 'List/Item';
// Rendering Array
$array310 = array();
$array311 = array (
);$array310['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array311);
$array312 = array (
);$array310['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array312);
$array313 = array (
);$array310['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array313);
$arguments308['arguments'] = $array310;

$output307 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments308, $renderChildrenClosure309, $renderingContext);

$output307 .= '
                ';
return $output307;
};
$arguments304 = array();
$arguments304['each'] = NULL;
$arguments304['as'] = NULL;
$arguments304['key'] = NULL;
$arguments304['reverse'] = false;
$arguments304['iteration'] = NULL;
$array306 = array (
);$arguments304['each'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator.paginatedItems', $array306);
$arguments304['as'] = 'newsItem';
$arguments304['iteration'] = 'iterator';

$output292 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments304, $renderChildrenClosure305, $renderingContext);

$output292 .= '
              </div>
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure315 = function() use ($renderingContext, $self) {
$output319 = '';

$output319 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure321 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments320 = array();
$arguments320['section'] = NULL;
$arguments320['partial'] = NULL;
$arguments320['delegate'] = NULL;
$arguments320['renderable'] = NULL;
$arguments320['arguments'] = array (
);
$arguments320['optional'] = false;
$arguments320['default'] = NULL;
$arguments320['contentAs'] = NULL;
$arguments320['debug'] = true;
$arguments320['partial'] = 'List/Pagination';
// Rendering Array
$array322 = array();
$array323 = array (
);$array322['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array323);
$array324 = array (
);$array322['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array324);
$arguments320['arguments'] = $array322;

$output319 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments320, $renderChildrenClosure321, $renderingContext);

$output319 .= '
              ';
return $output319;
};
$arguments314 = array();
$arguments314['then'] = NULL;
$arguments314['else'] = NULL;
$arguments314['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array316 = array();
$array317 = array (
);$array316['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertBelow', $array317);

$expression318 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments314['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression318(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array316)
					),
					$renderingContext
				);
$arguments314['__thenClosure'] = $renderChildrenClosure315;

$output292 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments314, $renderChildrenClosure315, $renderingContext);

$output292 .= '
            ';
return $output292;
};
$arguments290 = array();
$arguments290['if'] = NULL;

$output276 .= '';

$output276 .= '
          ';
return $output276;
};
$arguments227 = array();
$arguments227['then'] = NULL;
$arguments227['else'] = NULL;
$arguments227['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array273 = array();
$array274 = array (
);$array273['0'] = $renderingContext->getVariableProvider()->getByPath('settings.hidePagination', $array274);

$expression275 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments227['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression275(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array273)
					),
					$renderingContext
				);
$arguments227['__thenClosure'] = function() use ($renderingContext, $self) {
$output229 = '';

$output229 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure231 = function() use ($renderingContext, $self) {
$output233 = '';

$output233 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure235 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments234 = array();
$arguments234['section'] = NULL;
$arguments234['partial'] = NULL;
$arguments234['delegate'] = NULL;
$arguments234['renderable'] = NULL;
$arguments234['arguments'] = array (
);
$arguments234['optional'] = false;
$arguments234['default'] = NULL;
$arguments234['contentAs'] = NULL;
$arguments234['debug'] = true;
$arguments234['partial'] = 'List/Item';
// Rendering Array
$array236 = array();
$array237 = array (
);$array236['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array237);
$array238 = array (
);$array236['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array238);
$array239 = array (
);$array236['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array239);
$arguments234['arguments'] = $array236;

$output233 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments234, $renderChildrenClosure235, $renderingContext);

$output233 .= '
                ';
return $output233;
};
$arguments230 = array();
$arguments230['each'] = NULL;
$arguments230['as'] = NULL;
$arguments230['key'] = NULL;
$arguments230['reverse'] = false;
$arguments230['iteration'] = NULL;
$array232 = array (
);$arguments230['each'] = $renderingContext->getVariableProvider()->getByPath('news', $array232);
$arguments230['as'] = 'newsItem';
$arguments230['iteration'] = 'iterator';

$output229 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments230, $renderChildrenClosure231, $renderingContext);

$output229 .= '
              </div>
            ';
return $output229;
};
$arguments227['__elseClosures'][] = function() use ($renderingContext, $self) {
$output240 = '';

$output240 .= '
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure242 = function() use ($renderingContext, $self) {
$output246 = '';

$output246 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure248 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments247 = array();
$arguments247['section'] = NULL;
$arguments247['partial'] = NULL;
$arguments247['delegate'] = NULL;
$arguments247['renderable'] = NULL;
$arguments247['arguments'] = array (
);
$arguments247['optional'] = false;
$arguments247['default'] = NULL;
$arguments247['contentAs'] = NULL;
$arguments247['debug'] = true;
$arguments247['partial'] = 'List/Pagination';
// Rendering Array
$array249 = array();
$array250 = array (
);$array249['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array250);
$array251 = array (
);$array249['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array251);
$arguments247['arguments'] = $array249;

$output246 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments247, $renderChildrenClosure248, $renderingContext);

$output246 .= '
              ';
return $output246;
};
$arguments241 = array();
$arguments241['then'] = NULL;
$arguments241['else'] = NULL;
$arguments241['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array243 = array();
$array244 = array (
);$array243['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertAbove', $array244);

$expression245 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments241['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression245(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array243)
					),
					$renderingContext
				);
$arguments241['__thenClosure'] = $renderChildrenClosure242;

$output240 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments241, $renderChildrenClosure242, $renderingContext);

$output240 .= '
              <div class="news-grid">
                ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper
$renderChildrenClosure253 = function() use ($renderingContext, $self) {
$output255 = '';

$output255 .= '
                  ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure257 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments256 = array();
$arguments256['section'] = NULL;
$arguments256['partial'] = NULL;
$arguments256['delegate'] = NULL;
$arguments256['renderable'] = NULL;
$arguments256['arguments'] = array (
);
$arguments256['optional'] = false;
$arguments256['default'] = NULL;
$arguments256['contentAs'] = NULL;
$arguments256['debug'] = true;
$arguments256['partial'] = 'List/Item';
// Rendering Array
$array258 = array();
$array259 = array (
);$array258['newsItem'] = $renderingContext->getVariableProvider()->getByPath('newsItem', $array259);
$array260 = array (
);$array258['settings'] = $renderingContext->getVariableProvider()->getByPath('settings', $array260);
$array261 = array (
);$array258['iterator'] = $renderingContext->getVariableProvider()->getByPath('iterator', $array261);
$arguments256['arguments'] = $array258;

$output255 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments256, $renderChildrenClosure257, $renderingContext);

$output255 .= '
                ';
return $output255;
};
$arguments252 = array();
$arguments252['each'] = NULL;
$arguments252['as'] = NULL;
$arguments252['key'] = NULL;
$arguments252['reverse'] = false;
$arguments252['iteration'] = NULL;
$array254 = array (
);$arguments252['each'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator.paginatedItems', $array254);
$arguments252['as'] = 'newsItem';
$arguments252['iteration'] = 'iterator';

$output240 .= TYPO3Fluid\Fluid\ViewHelpers\ForViewHelper::renderStatic($arguments252, $renderChildrenClosure253, $renderingContext);

$output240 .= '
              </div>
              ';
// Rendering ViewHelper TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper
$renderChildrenClosure263 = function() use ($renderingContext, $self) {
$output267 = '';

$output267 .= '
                ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper
$renderChildrenClosure269 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments268 = array();
$arguments268['section'] = NULL;
$arguments268['partial'] = NULL;
$arguments268['delegate'] = NULL;
$arguments268['renderable'] = NULL;
$arguments268['arguments'] = array (
);
$arguments268['optional'] = false;
$arguments268['default'] = NULL;
$arguments268['contentAs'] = NULL;
$arguments268['debug'] = true;
$arguments268['partial'] = 'List/Pagination';
// Rendering Array
$array270 = array();
$array271 = array (
);$array270['pagination'] = $renderingContext->getVariableProvider()->getByPath('pagination.pagination', $array271);
$array272 = array (
);$array270['paginator'] = $renderingContext->getVariableProvider()->getByPath('pagination.paginator', $array272);
$arguments268['arguments'] = $array270;

$output267 .= TYPO3\CMS\Fluid\ViewHelpers\RenderViewHelper::renderStatic($arguments268, $renderChildrenClosure269, $renderingContext);

$output267 .= '
              ';
return $output267;
};
$arguments262 = array();
$arguments262['then'] = NULL;
$arguments262['else'] = NULL;
$arguments262['condition'] = false;
// Rendering Boolean node
// Rendering Array
$array264 = array();
$array265 = array (
);$array264['0'] = $renderingContext->getVariableProvider()->getByPath('settings.list.paginate.insertBelow', $array265);

$expression266 = function($context) {return TYPO3Fluid\Fluid\Core\Parser\BooleanParser::convertNodeToBoolean($context["node0"]);};
$arguments262['condition'] = TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::convertToBoolean(
					$expression266(
						TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode::gatherContext($renderingContext, $array264)
					),
					$renderingContext
				);
$arguments262['__thenClosure'] = $renderChildrenClosure263;

$output240 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments262, $renderChildrenClosure263, $renderingContext);

$output240 .= '
            ';
return $output240;
};

$output225 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments227, $renderChildrenClosure228, $renderingContext);

$output225 .= '
        </div>
      ';
return $output225;
};
$arguments223['__elseClosures'][] = function() use ($renderingContext, $self) {
$output325 = '';

$output325 .= '
        <div class="no-news-found">
          ';
// Rendering ViewHelper TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper
$renderChildrenClosure327 = function() use ($renderingContext, $self) {
return NULL;
};
$arguments326 = array();
$arguments326['key'] = NULL;
$arguments326['id'] = NULL;
$arguments326['default'] = NULL;
$arguments326['arguments'] = NULL;
$arguments326['extensionName'] = NULL;
$arguments326['languageKey'] = NULL;
$arguments326['alternativeLanguageKeys'] = NULL;
$arguments326['key'] = 'list_nonewsfound';

$output325 .= call_user_func_array( function ($var) { return (is_string($var) || (is_object($var) && method_exists($var, '__toString')) ? htmlspecialchars((string) $var, ENT_QUOTES) : $var); }, [TYPO3\CMS\Fluid\ViewHelpers\TranslateViewHelper::renderStatic($arguments326, $renderChildrenClosure327, $renderingContext)]);

$output325 .= '
        </div>
      ';
return $output325;
};

$output222 .= TYPO3Fluid\Fluid\ViewHelpers\IfViewHelper::renderStatic($arguments223, $renderChildrenClosure224, $renderingContext);

$output222 .= '
    <!--TYPO3SEARCH_begin-->
  ';
return $output222;
};
$arguments220 = array();
$arguments220['name'] = NULL;
$arguments220['name'] = 'content';

$output217 .= NULL;

$output217 .= '

';

return $output217;
}


}
#