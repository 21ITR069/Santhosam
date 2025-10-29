<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* posting_review.html */
class __TwigTemplate_d242c144601bcea2abba7e814852b527e287b8b886452a93382d1cfe195dab0f extends \Twig\Template
{
    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        // line 1
        echo "<h3>";
        echo $this->env->getExtension('phpbb\template\twig\extension')->lang("POST_REVIEW");
        echo "</h3>

<p>";
        // line 3
        echo $this->env->getExtension('phpbb\template\twig\extension')->lang("POST_REVIEW_EXPLAIN");
        echo "</p>

";
        // line 5
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable($this->getAttribute(($context["loops"] ?? null), "post_review_row", []));
        foreach ($context['_seq'] as $context["_key"] => $context["post_review_row"]) {
            // line 6
            if ($this->getAttribute($context["post_review_row"], "S_IGNORE_POST", [])) {
                // line 7
                echo "<div class=\"post bg3 post-ignore\">
\t<div class=\"inner\">
\t\t";
                // line 9
                echo $this->getAttribute($context["post_review_row"], "L_IGNORE_POST", []);
                echo "
";
            } else {
                // line 11
                echo "<div class=\"post ";
                if (($this->getAttribute($context["post_review_row"], "S_ROW_COUNT", []) % 2 == 1)) {
                    echo "bg1";
                } else {
                    echo "bg2";
                }
                echo "\">
\t<div class=\"inner\">
";
            }
            // line 14
            echo "
\t<div class=\"postbody\" id=\"ppr";
            // line 15
            echo $this->getAttribute($context["post_review_row"], "POST_ID", []);
            echo "\">
\t\t<h3><a href=\"#ppr";
            // line 16
            echo $this->getAttribute($context["post_review_row"], "POST_ID", []);
            echo "\">";
            echo $this->getAttribute($context["post_review_row"], "POST_SUBJECT", []);
            echo "</a></h3>
\t\t<p class=\"author\">
\t\t\t";
            // line 18
            if (($context["S_IS_BOT"] ?? null)) {
                // line 19
                echo "\t\t\t\t<span><i class=\"icon fa-file fa-fw icon-lightgray icon-md\" aria-hidden=\"true\"></i><span class=\"sr-only\">";
                echo $this->getAttribute($context["post_review_row"], "MINI_POST", []);
                echo "</span></span>
\t\t\t";
            } else {
                // line 21
                echo "\t\t\t\t<a href=\"";
                echo $this->getAttribute($context["post_review_row"], "U_MINI_POST", []);
                echo "\" title=\"";
                echo $this->getAttribute($context["post_review_row"], "MINI_POST", []);
                echo "\">
\t\t\t\t\t<i class=\"icon fa-file fa-fw icon-lightgray icon-md\" aria-hidden=\"true\"></i><span class=\"sr-only\">";
                // line 22
                echo $this->getAttribute($context["post_review_row"], "MINI_POST", []);
                echo "</span>
\t\t\t\t</a>
\t\t\t";
            }
            // line 25
            echo "\t\t\t";
            echo $this->env->getExtension('phpbb\template\twig\extension')->lang("POST_BY_AUTHOR");
            echo "<strong>  ";
            echo $this->getAttribute($context["post_review_row"], "POST_AUTHOR_FULL", []);
            echo "</strong> &raquo; ";
            echo $this->getAttribute($context["post_review_row"], "POST_DATE", []);
            echo "
\t\t</p>
\t\t<div class=\"content\">";
            // line 27
            echo $this->getAttribute($context["post_review_row"], "MESSAGE", []);
            echo "</div>

\t\t";
            // line 29
            if ($this->getAttribute($context["post_review_row"], "S_HAS_ATTACHMENTS", [])) {
                // line 30
                echo "\t\t\t<dl class=\"attachbox\">
\t\t\t\t<dt>";
                // line 31
                echo $this->env->getExtension('phpbb\template\twig\extension')->lang("ATTACHMENTS");
                echo "</dt>
\t\t\t\t";
                // line 32
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute($context["post_review_row"], "attachment", []));
                foreach ($context['_seq'] as $context["_key"] => $context["attachment"]) {
                    // line 33
                    echo "\t\t\t\t\t<dd>";
                    echo $this->getAttribute($context["attachment"], "DISPLAY_ATTACHMENT", []);
                    echo "</dd>
\t\t\t\t";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['attachment'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 35
                echo "\t\t\t</dl>
\t\t";
            }
            // line 37
            echo "
\t</div>

\t</div>
</div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['post_review_row'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 43
        echo "
<hr />
";
    }

    public function getTemplateName()
    {
        return "posting_review.html";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  154 => 43,  143 => 37,  139 => 35,  130 => 33,  126 => 32,  122 => 31,  119 => 30,  117 => 29,  112 => 27,  102 => 25,  96 => 22,  89 => 21,  83 => 19,  81 => 18,  74 => 16,  70 => 15,  67 => 14,  56 => 11,  51 => 9,  47 => 7,  45 => 6,  41 => 5,  36 => 3,  30 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Source("", "posting_review.html", "");
    }
}
