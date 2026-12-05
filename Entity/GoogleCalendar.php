<?php declare(strict_types=1);

/*
 * This file is part of the Rapsys AirBundle package.
 *
 * (c) Raphaël Gertz <symfony@rapsys.eu>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Rapsys\AirBundle\Entity;

use Doctrine\ORM\Event\PreUpdateEventArgs;

/**
 * GoogleCalendar
 */
class GoogleCalendar {
	/**
	 * Primary key
	 */
	private ?int $id = null;

	/**
	 * Create datetime
	 */
	private \DateTimeImmutable $created;

	/**
	 * Update datetime
	 */
	private \DateTimeImmutable $updated;

	/**
	 * Constructor
	 *
	 * @param GoogleToken $googleToken The google token
	 * @param string $mail The google calendar id
	 * @param string $summary The google calendar summary
	 * @param \DateTimeImmutable $synchronized The google calendar last synchronization
	 */
	public function __construct(private GoogleToken $googleToken, private string $mail, private string $summary, private \DateTimeImmutable $synchronized = new \DateTime('now')) {
		//Set defaults
		$this->created = new \DateTimeImmutable('now');
		$this->updated = new \DateTimeImmutable('now');
	}

	/**
	 * Get id
	 *
	 * @return ?int
	 */
	public function getId(): ?int {
		return $this->id;
	}

	/**
	 * Set mail
	 *
	 * @param string $mail
	 * @return GoogleCalendar
	 */
	public function setMail(string $mail): GoogleCalendar {
		$this->mail = $mail;

		return $this;
	}

	/**
	 * Get mail
	 *
	 * @return string
	 */
	public function getMail(): string {
		return $this->mail;
	}

	/**
	 * Set summary
	 *
	 * @param string $summary
	 * @return GoogleCalendar
	 */
	public function setSummary(string $summary): GoogleCalendar {
		$this->summary = $summary;

		return $this;
	}

	/**
	 * Get summary
	 *
	 * @return string
	 */
	public function getSummary(): string {
		return $this->summary;
	}

	/**
	 * Set synchronized
	 *
	 * @param \DateTimeImmutable $synchronized
	 *
	 * @return GoogleCalendar
	 */
	public function setSynchronized(\DateTimeImmutable $synchronized): GoogleCalendar {
		$this->synchronized = $synchronized;

		return $this;
	}

	/**
	 * Get synchronized
	 *
	 * @return \DateTimeImmutable
	 */
	public function getSynchronized(): \DateTimeImmutable {
		return $this->synchronized;
	}

	/**
	 * Set created
	 *
	 * @param \DateTimeImmutable $created
	 *
	 * @return GoogleCalendar
	 */
	public function setCreated(\DateTimeImmutable $created): GoogleCalendar {
		$this->created = $created;

		return $this;
	}

	/**
	 * Get created
	 *
	 * @return \DateTimeImmutable
	 */
	public function getCreated(): \DateTimeImmutable {
		return $this->created;
	}

	/**
	 * Set updated
	 *
	 * @param \DateTimeImmutable $updated
	 *
	 * @return GoogleCalendar
	 */
	public function setUpdated(\DateTimeImmutable $updated): GoogleCalendar {
		$this->updated = $updated;

		return $this;
	}

	/**
	 * Get updated
	 *
	 * @return \DateTimeImmutable
	 */
	public function getUpdated(): \DateTimeImmutable {
		return $this->updated;
	}

	/**
	 * Set google token
	 *
	 * @param \Rapsys\AirBundle\Entity\GoogleToken $googleToken
	 *
	 * @return GoogleCalendar
	 */
	public function setGoogleToken(GoogleToken $googleToken): GoogleCalendar {
		$this->googleToken = $googleToken;

		return $this;
	}

	/**
	 * Get google token
	 *
	 * @return \Rapsys\AirBundle\Entity\GoogleToken
	 */
	public function getGoogleToken(): GoogleToken {
		return $this->googleToken;
	}

	/**
	 * {@inheritdoc}
	 */
	public function preUpdate(PreUpdateEventArgs $eventArgs): ?GoogleCalendar {
		//Check that we have an snippet instance
		if (($entity = $eventArgs->getObject()) instanceof GoogleCalendar) {
			//Set updated value
			return $entity->setUpdated(new \DateTimeImmutable('now'));
		}
	}
}
