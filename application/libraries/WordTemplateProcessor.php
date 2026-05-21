<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Custom Word Template Processor
 * Handles both {placeholder} and ${placeholder} formats
 */
class WordTemplateProcessor
{
    protected $tempDocumentMainPart;
    protected $tempDocumentHeaders = [];
    protected $tempDocumentFooters = [];
    protected $zipClass;
    protected $tempDocumentFilename;

    /**
     * @param string $documentTemplate Path to template file
     */
    public function __construct($documentTemplate = null)
    {
        if ($documentTemplate !== null) {
            $this->loadTemplate($documentTemplate);
        }
    }

    /**
     * Load template file
     */
    public function loadTemplate($documentTemplate)
    {
        // Check if file exists
        if (!file_exists($documentTemplate)) {
            throw new Exception("Template file not found: {$documentTemplate}");
        }

        // Create temp file
        $this->tempDocumentFilename = tempnam(sys_get_temp_dir(), 'WordTemplate');
        copy($documentTemplate, $this->tempDocumentFilename);

        // Open zip
        $this->zipClass = new ZipArchive();
        $this->zipClass->open($this->tempDocumentFilename);

        // Read main document content
        $this->tempDocumentMainPart = $this->zipClass->getFromName('word/document.xml');

        // Read headers
        $index = 1;
        while ($this->zipClass->locateName("word/header{$index}.xml") !== false) {
            $this->tempDocumentHeaders[$index] = $this->zipClass->getFromName("word/header{$index}.xml");
            $index++;
        }

        // Read footers
        $index = 1;
        while ($this->zipClass->locateName("word/footer{$index}.xml") !== false) {
            $this->tempDocumentFooters[$index] = $this->zipClass->getFromName("word/footer{$index}.xml");
            $index++;
        }

        // Clean all placeholders to fix split XML tags
        $this->cleanAllPlaceholders();
    }

    /**
     * Clean all placeholders in the document by merging split XML runs
     * This handles cases where Word splits ${placeholder} into multiple <w:r> elements
     */
    protected function cleanAllPlaceholders()
    {
        // Clean main document
        $this->tempDocumentMainPart = $this->fixSplitPlaceholders($this->tempDocumentMainPart);

        // Clean headers
        foreach ($this->tempDocumentHeaders as $index => $header) {
            $this->tempDocumentHeaders[$index] = $this->fixSplitPlaceholders($header);
        }

        // Clean footers
        foreach ($this->tempDocumentFooters as $index => $footer) {
            $this->tempDocumentFooters[$index] = $this->fixSplitPlaceholders($footer);
        }
    }

    /**
     * Fix placeholders that are split across multiple XML runs
     * Example: <w:t>${</w:t></w:r><w:r><w:t>hari}</w:t> becomes <w:t>${hari}</w:t>
     */
    protected function fixSplitPlaceholders($content)
    {
        // Pattern: Find ${ followed by </w:t></w:r> and then <w:r...><w:t> and then the rest of placeholder
        // This handles: ${</w:t></w:r><w:r><w:t>variablename}
        $pattern = '/\$\{<\/w:t><\/w:r>(<w:r[^>]*>)?<w:t[^>]*>([a-zA-Z_][a-zA-Z0-9_]*)\}/';
        $content = preg_replace($pattern, '${$2}', $content);

        // Also handle with multiple splits: ${</w:t></w:r><w:r><w:t>var</w:t></w:r><w:r><w:t>name}
        // We need to repeatedly apply this until no more changes
        $previousContent = '';
        while ($previousContent !== $content) {
            $previousContent = $content;

            // Merge adjacent w:t elements within the same w:r when they form a placeholder
            $content = preg_replace(
                '/(<w:t[^>]*>)(\$?\{?)([^<]*)<\/w:t><\/w:r>(<w:r[^>]*>)?<w:t[^>]*>([a-zA-Z_][a-zA-Z0-9_]*\}?)(<\/w:t>)/',
                '$1$2$3$5$6',
                $content
            );
        }

        return $content;
    }


    /**
     * Set a value for a placeholder
     * Handles both {placeholder} and ${placeholder} formats
     */
    public function setValue($search, $replace)
    {
        // Clean the main document first to fix split placeholders
        $this->tempDocumentMainPart = $this->cleanPlaceholder($this->tempDocumentMainPart, $search);

        // Escape the replacement value for XML
        $escapedReplace = htmlspecialchars($replace, ENT_XML1);

        // Replace ${placeholder} format FIRST (more specific)
        $this->tempDocumentMainPart = str_replace('${' . $search . '}', $escapedReplace, $this->tempDocumentMainPart);
        // Then replace {placeholder} format
        $this->tempDocumentMainPart = str_replace('{' . $search . '}', $escapedReplace, $this->tempDocumentMainPart);

        // Also replace in headers
        foreach ($this->tempDocumentHeaders as $index => $header) {
            $this->tempDocumentHeaders[$index] = $this->cleanPlaceholder($header, $search);
            $this->tempDocumentHeaders[$index] = str_replace('${' . $search . '}', $escapedReplace, $this->tempDocumentHeaders[$index]);
            $this->tempDocumentHeaders[$index] = str_replace('{' . $search . '}', $escapedReplace, $this->tempDocumentHeaders[$index]);
        }

        // Also replace in footers
        foreach ($this->tempDocumentFooters as $index => $footer) {
            $this->tempDocumentFooters[$index] = $this->cleanPlaceholder($footer, $search);
            $this->tempDocumentFooters[$index] = str_replace('${' . $search . '}', $escapedReplace, $this->tempDocumentFooters[$index]);
            $this->tempDocumentFooters[$index] = str_replace('{' . $search . '}', $escapedReplace, $this->tempDocumentFooters[$index]);
        }
    }

    /**
     * Clean placeholder that might be split across XML tags
     */
    protected function cleanPlaceholder($content, $search)
    {
        // Handle case where ${search} is split like: ${</w:t></w:r><w:r><w:t>search}
        // This pattern matches ${ followed by any XML tags, then the search term (possibly split), then }

        // First approach: Handle ${ being separated from the variable name
        // Pattern: ${ ... XML tags ... variablename}
        $pattern1 = '/\$\{(<\/w:t><\/w:r>.*?<w:r[^>]*><w:t[^>]*>)' . preg_quote($search, '/') . '\}/s';
        $content = preg_replace($pattern1, '${' . $search . '}', $content);

        // Second approach: Handle the case where $ and { are split
        $content = preg_replace('/\$(<[^>]*>)+\{/', '${', $content);

        // Third approach: More aggressive - find ${...search...} where search might have XML in between
        $searchChars = str_split($search);
        $patternParts = [];
        foreach ($searchChars as $char) {
            $patternParts[] = preg_quote($char, '/') . '(?:<[^>]*>)*';
        }

        // Pattern for ${search} split across tags
        $dollarPattern = '/\$\{(?:<[^>]*>)*' . implode('', $patternParts) . '\}/s';
        $content = preg_replace_callback($dollarPattern, function ($matches) use ($search) {
            return '${' . $search . '}';
        }, $content);

        // Pattern for {search} split across tags  
        $bracePattern = '/\{(?:<[^>]*>)*' . implode('', $patternParts) . '\}/s';
        $content = preg_replace_callback($bracePattern, function ($matches) use ($search) {
            return '{' . $search . '}';
        }, $content);

        // Fourth approach: Handle the specific pattern from template where ${</w:t></w:r><w:r><w:t>varname}
        // This regex removes XML tags between ${ and the variable name
        $specificPattern = '/\$\{<\/w:t><\/w:r><w:r[^>]*><w:t>(' . preg_quote($search, '/') . ')\}/s';
        $content = preg_replace($specificPattern, '${$1}', $content);

        return $content;
    }

    /**
     * Set image value for a placeholder
     */
    public function setImageValue($search, $options)
    {
        $imagePath = isset($options['path']) ? $options['path'] : '';
        $width = isset($options['width']) ? $options['width'] : 400;
        $height = isset($options['height']) ? $options['height'] : 300;
        $ratio = isset($options['ratio']) ? $options['ratio'] : true;

        if (!file_exists($imagePath)) {
            $this->setValue($search, '[Gambar tidak ditemukan]');
            return;
        }

        // Get image info
        $imageInfo = getimagesize($imagePath);
        if ($imageInfo === false) {
            $this->setValue($search, '[Format gambar tidak valid]');
            return;
        }

        // Calculate dimensions maintaining ratio
        if ($ratio) {
            $origWidth = $imageInfo[0];
            $origHeight = $imageInfo[1];
            $aspectRatio = $origWidth / $origHeight;

            if ($width / $height > $aspectRatio) {
                $width = $height * $aspectRatio;
            } else {
                $height = $width / $aspectRatio;
            }
        }

        // Convert to EMU (English Metric Units)
        $widthEmu = (int) ($width * 9525);
        $heightEmu = (int) ($height * 9525);

        // Read image data
        $imageData = file_get_contents($imagePath);
        $imageExtension = image_type_to_extension($imageInfo[2], false);

        // Generate unique ID for the image
        $imageId = 'rId' . (100 + rand(1, 999));
        $imageName = 'image_' . uniqid() . '.' . $imageExtension;

        // Add image to the archive
        $this->zipClass->addFromString('word/media/' . $imageName, $imageData);

        // Update relationships
        $relsContent = $this->zipClass->getFromName('word/_rels/document.xml.rels');
        $newRelationship = '<Relationship Id="' . $imageId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/' . $imageName . '"/>';
        $relsContent = str_replace('</Relationships>', $newRelationship . '</Relationships>', $relsContent);
        $this->zipClass->addFromString('word/_rels/document.xml.rels', $relsContent);

        // Create image XML for Word
        $imageXml = '<w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0">';
        $imageXml .= '<wp:extent cx="' . $widthEmu . '" cy="' . $heightEmu . '"/>';
        $imageXml .= '<wp:effectExtent l="0" t="0" r="0" b="0"/>';
        $imageXml .= '<wp:docPr id="' . rand(1000, 9999) . '" name="Picture"/>';
        $imageXml .= '<wp:cNvGraphicFramePr><a:graphicFrameLocks xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" noChangeAspect="1"/></wp:cNvGraphicFramePr>';
        $imageXml .= '<a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">';
        $imageXml .= '<a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">';
        $imageXml .= '<pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">';
        $imageXml .= '<pic:nvPicPr><pic:cNvPr id="0" name="Picture"/><pic:cNvPicPr/></pic:nvPicPr>';
        $imageXml .= '<pic:blipFill><a:blip r:embed="' . $imageId . '" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill>';
        $imageXml .= '<pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $widthEmu . '" cy="' . $heightEmu . '"/></a:xfrm>';
        $imageXml .= '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr>';
        $imageXml .= '</pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r>';

        // Clean and replace placeholder with image
        $this->tempDocumentMainPart = $this->cleanPlaceholder($this->tempDocumentMainPart, $search);

        // Replace placeholder patterns
        $patterns = [
            '/\$\{' . preg_quote($search, '/') . '\}/',
            '/\{' . preg_quote($search, '/') . '\}/',
        ];

        foreach ($patterns as $pattern) {
            $this->tempDocumentMainPart = preg_replace($pattern, $imageXml, $this->tempDocumentMainPart);
        }
    }

    /**
     * Save the document to a file
     */
    public function saveAs($filename)
    {
        // Update main document
        $this->zipClass->addFromString('word/document.xml', $this->tempDocumentMainPart);

        // Update headers
        foreach ($this->tempDocumentHeaders as $index => $header) {
            $this->zipClass->addFromString("word/header{$index}.xml", $header);
        }

        // Update footers
        foreach ($this->tempDocumentFooters as $index => $footer) {
            $this->zipClass->addFromString("word/footer{$index}.xml", $footer);
        }

        // Close zip
        $this->zipClass->close();

        // Move to destination
        copy($this->tempDocumentFilename, $filename);
        unlink($this->tempDocumentFilename);
    }

    /**
     * Get list of variables in the document
     */
    public function getVariables()
    {
        $variables = [];

        // Find ${...} patterns
        preg_match_all('/\$\{([^}]+)\}/', $this->tempDocumentMainPart, $matches1);
        // Find {...} patterns (but not XML tags)
        preg_match_all('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', $this->tempDocumentMainPart, $matches2);

        $variables = array_merge(
            isset($matches1[1]) ? $matches1[1] : [],
            isset($matches2[1]) ? $matches2[1] : []
        );

        return array_unique($variables);
    }
}
