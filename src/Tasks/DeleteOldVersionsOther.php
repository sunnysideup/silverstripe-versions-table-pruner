<?php

declare(strict_types=1);

namespace Sunnysideup\VersionsTablePruner\Tasks;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use SilverStripe\Control\Director;
use SilverStripe\Dev\BuildTask;
use SilverStripe\ORM\DB;

class DeleteOldVersionsOther extends BuildTask
{
    protected string $title = 'Cleanup old ChangeSet records';

    protected static string $description = 'Deletes old ChangeSet and orphaned ChangeSetItems.';

    protected static string $commandName = 'delete-old-change-sets';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        if (! Director::is_cli()) {
            $output->writeln('This task can only be run on the command line.');

            return;
        }
        $this->deleteOldChangeSets();
        $this->deleteOrphanChangeSetItems();
        $this->deleteOrphanChangeSetItemReferencedBy();
        DB::alteration_message('----------------------------------');
        return Command::SUCCESS;
    }

    private function deleteOldChangeSets(): void
    {
        DB::alteration_message('Deleting ChangeSets older than 3 months', 'deleted');
        DB::query(
            'DELETE FROM ChangeSet
             WHERE LastEdited < DATE_SUB(NOW(), INTERVAL 3 MONTH)'
        );
    }

    private function deleteOrphanChangeSetItems(): void
    {
        DB::alteration_message('Deleting orphaned ChangeSetItems', 'deleted');
        DB::query(
            'DELETE CSI
             FROM ChangeSetItem CSI
             LEFT JOIN ChangeSet CS ON CS.ID = CSI.ChangeSetID
             WHERE CS.ID IS NULL'
        );
    }

    private function deleteOrphanChangeSetItemReferencedBy(): void
    {
        DB::alteration_message('Deleting orphaned ChangeSetItem_ReferencedBy records', 'deleted');
        DB::query(
            'DELETE CSRB
             FROM ChangeSetItem_ReferencedBy CSRB
             LEFT JOIN ChangeSetItem CSI ON CSI.ID = CSRB.ChangeSetItemID
             WHERE CSI.ID IS NULL'
        );
    }
}
