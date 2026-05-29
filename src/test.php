<?php

/**
 * @psalm-immutable
 */
final class PushPsalm {

	protected function test(ClassThatDoesNotExist $userKey): void {
		$this->appConfig->inTest($userKey);
	}

}
