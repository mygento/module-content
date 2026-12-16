<?php

/**
 * @author Mygento Team
 * @copyright 2019-2027 Mygento (https://www.mygento.com)
 * @package Mygento_Content
 */

namespace Mygento\Content\Console\Command;

use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ExportCmsBlock extends AbstractExport
{
    /**
     * @var \Magento\Cms\Api\BlockRepositoryInterface
     */
    private $repo;

    /**
     * @param \Magento\Cms\Api\BlockRepositoryInterface $repo
     * @param \Mygento\Content\Helper\Data $helper
     * @param \Magento\Framework\Filesystem $fs
     * @param \Magento\Framework\App\Filesystem\DirectoryList $directory
     * @param \Magento\Framework\Api\SearchCriteriaBuilder $builder
     */
    public function __construct(
        \Magento\Cms\Api\BlockRepositoryInterface $repo,
        \Mygento\Content\Helper\Data $helper,
        \Magento\Framework\Filesystem $fs,
        \Magento\Framework\App\Filesystem\DirectoryList $directory,
        \Magento\Framework\Api\SearchCriteriaBuilder $builder,
    ) {
        parent::__construct($helper, $fs, $directory, $builder);
        $this->repo = $repo;
    }

    /**
     * Configures the current command.
     */
    protected function configure()
    {
        $this->setName('setup:content:export-cms-block')
            ->setDescription('Export CMS Blocks to files')
            ->setDefinition($this->getOptions());
        parent::configure();
    }

    /**
     * @param Symfony\Component\Console\Input\InputInterface $input
     * @param Symfony\Component\Console\Output\OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $ids = $input->getOption(self::IDENTIFIER);
        if (is_array($ids) && count($ids) > 0) {
            $this->builder->addFilter(self::IDENTIFIER, $ids, 'in');
        }

        $stores = $input->getOption(self::STORE);
        if (is_array($stores) && count($stores) > 0) {
            $this->builder->addFilter(self::STORE, $stores, 'in');
        }

        $criteria = $this->builder->create();
        $result = $this->repo->getList($criteria);

        $output->setDecorated(true);
        $progress = new ProgressBar($output, $result->getTotalCount());
        $progress->setFormat(
            '<comment>Exporting block %message%</comment> %current%/%max% [%bar%] %percent:3s%% %elapsed%',
        );

        foreach ($result->getItems() as $item) {
            /** @var \Magento\Cms\Api\Data\BlockInterace $item */
            $progress->setMessage($item->getIdentifier());

            try {
                $this->writeFile(
                    $this->getFile('block', $item),
                    $this->helper->dumpContent('block', $item),
                    'cms',
                    $input->getOption(self::FORCE_RUN),
                );
            } catch (\Magento\Framework\Exception\FileSystemException $e) {
                $output->writeln('');
                $output->writeln('<error>' . $e->getMessage() . '</error>');
            }
            $progress->advance();
        }
        $output->writeln('');

        return \Magento\Framework\Console\Cli::RETURN_SUCCESS;
    }
}
