<?php

/**
 * Pronamic Events widget
*
* @since 1.0.0
* @see https://github.com/WordPress/WordPress/blob/3.5.1/wp-includes/default-widgets.php#L527
*/
class Pronamic_DateEvent implements Pronamic_DateEventInterface {
	/**
	 * Start date
	 *
	 * @var DateTime
	 */
	public $start;

	/**
	 * End date
	 *
	 * @var DateTime
	 */
	public $end;

	/**
	 * Constructs and intializes an date event
	 *
	 * The parameters have no type declaration, because implicitly nullable types are
	 * deprecated since PHP 8.4 and explicit nullable types require PHP 7.1.
	 *
	 * @param DateTime|null $start
	 * @param DateTime|null $end
	 */
	public function __construct( $start = null, $end = null ) {
		$this->start = ( null === $start ) ? new DateTime() : $start;
		$this->end   = ( null === $end ) ? $this->start : $end;
	}

	/**
	 * Get start date
	 *
	 * @return DateTime
	 */
	public function get_start() {
		return $this->start;
	}

	/**
	 * Set start date
	 *
	 * @param DateTime $date
	 */
	public function set_start( DateTime $date ) {
		$this->start = $date;
	}

	/**
	 * Get end date
	 *
	 * @return DateTime
	 */
	public function get_end() {
		return $this->end;
	}

	/**
	 * Set end date
	 *
	 * @param DateTime $date
	 */
	public function set_end( DateTime $date ) {
		$this->end = $date;
	}

	/**
	 * Get event hash code
	 *
	 * @see Pronamic_DateEventInterface::get_event_hash_code()
	 */
	public function get_event_hash_code() {
		$format = apply_filters( 'pronamic_events_hash_code_format', 'U' );

		$hash_code = '' . $this->start->format( $format ) . '-' . $this->end->format( $format );

		return $hash_code;
	}
}
