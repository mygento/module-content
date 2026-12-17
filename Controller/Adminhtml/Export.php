<?php

/**
 * @author Mygento Team
 * @copyright 2019-2027 Mygento (https://www.mygento.com)
 * @package Mygento_Content
 */

namespace Mygento\Content\Controller\Adminhtml;

use Magento\Framework\App\Filesystem\DirectoryList;

abstract class Export extends \Magento\Backend\App\Action
{
    /**
     * @var \Magento\Framework\Api\SearchCriteriaBuilder
     */
    protected $builder;

    /**
     * @var \Magento\Framework\App\Filesystem\DirectoryList
     */
    protected $directory;

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $jsonResult;

    /**
     * @var \Mygento\Content\Helper\Data
     */
    protected $helper;

    /**
     * @var \Magento\Framework\Filesystem
     */
    private $fs;

    /**
     * @param \Mygento\Content\Helper\Data $helper
     * @param \Magento\Framework\Controller\Result\JsonFactory $jsonResult
     * @param \Magento\Framework\Filesystem $fs
     * @param DirectoryList $directory
     * @param \Magento\Framework\Api\SearchCriteriaBuilder $builder
     * @param \Magento\Backend\App\Action\Context $context
     */
    public function __construct(
        \Mygento\Content\Helper\Data $helper,
        \Magento\Framework\Controller\Result\JsonFactory $jsonResult,
        \Magento\Framework\Filesystem $fs,
        \Magento\Framework\App\Filesystem\DirectoryList $directory,
        \Magento\Framework\Api\SearchCriteriaBuilder $builder,
        \Magento\Backend\App\Action\Context $context,
    ) {
        parent::__construct($context);

        $this->jsonResult = $jsonResult;
        $this->directory = $directory;
        $this->fs = $fs;
        $this->builder = $builder;
        $this->helper = $helper;
    }

    /**
     * @param string $name
     * @param string $content
     * @param string|null $folder
     */
    protected function writeFile(string $name, string $content, $folder = null)
    {
        $dir = 'content' . DIRECTORY_SEPARATOR;
        if ($folder) {
            $dir .= $folder . DIRECTORY_SEPARATOR;
        }
        $writeAdapter = $this->fs->getDirectoryWrite(DirectoryList::VAR_DIR);

        try {
            $writeAdapter->writeFile($dir . $name, $content);
        } catch (\Exception $e) {
            unset($e);
        }
    }

    /**
     * @param string $entity
     * @param \Magento\Cms\Model\Block|\Magento\Cms\Model\Page $item
     * @return string
     */
    protected function getFile(string $entity, $item)
    {
        return $this->helper->createFilename(
            $entity,
            $item->getIdentifier(),
            $item->getStoreCode(),
            $item->getId(),
        );
    }
}
