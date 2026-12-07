{
  description = "Development servers for Jeu du Pendu and its documentation";

  inputs.nixpkgs.url = "github:nixos/nixpkgs/nixos-unstable";

  outputs = { nixpkgs, ... }: {
    packages = nixpkgs.lib.genAttrs [
      "x86_64-linux"
      "aarch64-linux"
      "aarch64-darwin"
    ] (system:
      let
        pkgs = nixpkgs.legacyPackages.${system};
      in {
        default = pkgs.writeShellScriptBin "jeu-pendu" ''
          exec ${pkgs.php}/bin/php -S 127.0.0.1:8000 -t src "$@"
        '';

        docs = pkgs.writeShellScriptBin "jeu-pendu-docs" ''
          exec ${pkgs.zensical}/bin/zensical serve --dev-addr 127.0.0.1:8001 "$@"
        '';
      });
  };
}
