<?php

declare(strict_types=1);

namespace App\Tests\Integration\Doctrine;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Mapping\MappingDriver;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\Mapping\Driver\MappingDriverChain;
use PHPUnit\Framework\Attributes\CoversNothing;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * The entities of src/ are found by the container scan (auto_discover_entities), not by a mapping of App\Entity.
 *
 * @see config/packages/doctrine.yaml
 */
#[CoversNothing]
final class EntityDiscoveryTest extends KernelTestCase
{
    public function testTheEntitiesOfSrcAreMappedWithoutAnyMappingOfTheApplication(): void
    {
        $em = self::getContainer()->get(EntityManagerInterface::class);
        self::assertInstanceOf(EntityManagerInterface::class, $em);

        $driver = $em->getConfiguration()->getMetadataDriverImpl();
        self::assertInstanceOf(MappingDriver::class, $driver);
        $chain = $driver->getDriver();
        self::assertInstanceOf(MappingDriverChain::class, $chain);
        self::assertNotNull($chain->getDefaultDriver());
        foreach (array_keys($chain->getDrivers()) as $namespace) {
            self::assertStringStartsNotWith('App\\', $namespace);
        }

        self::assertContains(Book::class, $driver->getAllClassNames());
        self::assertFalse($em->getMetadataFactory()->isTransient(Book::class));
        self::assertSame('book', $em->getClassMetadata(Book::class)->getTableName());
    }
}
